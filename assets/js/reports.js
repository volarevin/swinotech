(() => {
  const filters = [
    { form: document.querySelector('#report-sales-trend-form'), trend: 'sales', exportPrefix: 'sales_trend', card: '#report-sales-trend-results', status: '#report-sales-trend-status', periodParam: 'sales_period', yearParam: 'sales_year', monthParam: 'sales_month' },
    { form: document.querySelector('#report-environment-form'), trend: 'environment', exportPrefix: 'environment', card: '#report-environment-results', status: '#report-environment-status', periodParam: 'environment_period', yearParam: 'environment_year', monthParam: 'environment_month' },
    { form: document.querySelector('#report-sales-detail-form'), trend: 'sales-detail', exportPrefix: 'sales_detail', card: '#report-sales-detail-results', status: '#report-sales-detail-status', fromParam: 'sales_detail_from', toParam: 'sales_detail_to' },
  ];
  const printButton = document.querySelector('#report-print');
  if (printButton) printButton.addEventListener('click', () => window.print());

  const salesChart = window.reportCharts && window.reportCharts.revenue;
  const environmentChart = window.reportCharts && window.reportCharts.environment;
  if (filters.some((filter) => !filter.form) || !salesChart || !environmentChart) return;

  const controllers = new Map();
  const currencyFormatter = new Intl.NumberFormat(undefined, {
    minimumFractionDigits: 2,
    maximumFractionDigits: 2,
  });
  const formatCurrency = (amount) => `₱${currencyFormatter.format(Number(amount))}`;

  const getState = (filter) => filter.trend === 'sales-detail'
    ? {
      from: filter.form.querySelector(`[name="${filter.fromParam}"]`).value,
      to: filter.form.querySelector(`[name="${filter.toParam}"]`).value,
    }
    : {
      period: filter.form.querySelector(`[name="${filter.periodParam}"]:checked`).value,
      year: filter.form.querySelector(`[name="${filter.yearParam}"]`).value,
      month: filter.form.querySelector(`[name="${filter.monthParam}"]`).value,
    };

  const formatDate = (value) => value
    ? new Date(`${value}T00:00:00`).toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' })
    : null;

  const updatePageUrl = () => {
    const url = new URL(window.location.href);
    ['from', 'to', 'trend_data', 'period', 'year', 'month', 'sales_detail_period', 'sales_detail_year', 'sales_detail_month'].forEach((key) => url.searchParams.delete(key));
    filters.forEach((filter) => {
      const state = getState(filter);
      if (filter.trend === 'sales-detail') {
        url.searchParams.set(filter.fromParam, state.from);
        url.searchParams.set(filter.toParam, state.to);
      } else {
        url.searchParams.set(filter.periodParam, state.period);
        url.searchParams.set(filter.yearParam, state.year);
        url.searchParams.set(filter.monthParam, state.month);
      }
    });
    window.history.replaceState({}, '', url.toString());
  };

  const getDateBounds = (state) => {
    if (state.period === 'yearly') {
      return { from: `${state.year}-01-01`, to: `${state.year}-12-31` };
    }
    const monthNumber = Number(state.month);
    const monthEnd = new Date(0);
    monthEnd.setUTCFullYear(Number(state.year), monthNumber, 0);
    const lastDay = monthEnd.getUTCDate();
    const month = String(monthNumber).padStart(2, '0');
    return {
      from: `${state.year}-${month}-01`,
      to: `${state.year}-${month}-${String(lastDay).padStart(2, '0')}`,
    };
  };

  const getPeriodDescription = (filter, state) => {
    if (filter.trend === 'sales-detail') {
      const from = formatDate(state.from);
      const to = formatDate(state.to);
      return from && to ? `${from} – ${to}` : (from ? `From ${from}` : (to ? `Through ${to}` : 'all dates'));
    }
    if (state.period === 'yearly') return state.year;
    const monthName = new Date(Number(state.year), Number(state.month) - 1, 1)
      .toLocaleString(undefined, { month: 'long' });
    return `${monthName} ${state.year}`;
  };

  const updateExportLink = (selector, type, state, filter) => {
    const url = new URL('export.php', window.location.href);
    url.searchParams.set('type', type);
    if (filter.trend === 'sales-detail') {
      if (state.from) url.searchParams.set('from', state.from);
      else url.searchParams.delete('from');
      if (state.to) url.searchParams.set('to', state.to);
      else url.searchParams.delete('to');
    } else {
      const bounds = getDateBounds(state);
      url.searchParams.set('from', bounds.from);
      url.searchParams.set('to', bounds.to);
    }
    document.querySelectorAll(selector).forEach((link) => {
      link.href = url.toString();
    });
  };

  const updateAllReportsExportLink = () => {
    const link = document.querySelector('[data-all-reports-export]');
    if (!link) return;

    const url = new URL(link.href);
    filters.forEach((filter) => {
      const state = getState(filter);
      if (filter.trend === 'sales-detail') {
        if (state.from) url.searchParams.set(`${filter.exportPrefix}_from`, state.from);
        else url.searchParams.delete(`${filter.exportPrefix}_from`);
        if (state.to) url.searchParams.set(`${filter.exportPrefix}_to`, state.to);
        else url.searchParams.delete(`${filter.exportPrefix}_to`);
      } else {
        const bounds = getDateBounds(state);
        url.searchParams.set(`${filter.exportPrefix}_from`, bounds.from);
        url.searchParams.set(`${filter.exportPrefix}_to`, bounds.to);
      }
    });
    link.href = url.toString();
  };

  updateAllReportsExportLink();

  const setBusy = (card, busy) => {
    card.setAttribute('aria-busy', String(busy));
    card.classList.toggle('is-updating', busy);
  };

  const fetchTrend = async (trend, state, signal) => {
    const url = new URL('index.php', window.location.href);
    url.searchParams.set('trend_data', trend);
    if (trend === 'sales-detail') {
      if (state.from) url.searchParams.set('from', state.from);
      if (state.to) url.searchParams.set('to', state.to);
    } else {
      url.searchParams.set('period', state.period);
      url.searchParams.set('year', state.year);
      url.searchParams.set('month', state.month);
    }
    const response = await fetch(url, {
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
      signal,
    });
    const payload = await response.json();
    if (!response.ok) throw new Error(payload.error || `Report request failed (${response.status}).`);
    return payload;
  };

  const renderSalesDetail = (payload) => {
    const list = document.querySelector('#report-sales-day-list');
    const empty = document.querySelector('#report-sales-detail-empty');
    if (!list || !empty) throw new Error('Sales detail is unavailable.');

    document.querySelector('#report-sales-detail-period').textContent = payload.period_label;
    document.querySelector('#report-sales-detail-interval').textContent = payload.interval_label;
    document.querySelector('#report-sales-total').textContent = formatCurrency(payload.total_revenue);
    document.querySelector('#report-sales-transactions').textContent = Number(payload.transactions).toLocaleString();
    document.querySelector('#report-sales-average').textContent = formatCurrency(payload.average_sale);
    list.replaceChildren();

    const activeBuckets = payload.buckets.filter((bucket) => Number(bucket.sales_count) > 0);
    const maximumRevenue = Math.max(1, ...activeBuckets.map((bucket) => Number(bucket.revenue)));
    activeBuckets.forEach((bucket) => {
      const receipts = Array.isArray(bucket.receipts) ? bucket.receipts : [];
      const item = document.createElement(receipts.length === 1 ? 'a' : 'details');
      item.className = 'report-sales-day';
      item.setAttribute('role', 'listitem');
      if (receipts.length === 1) {
        item.href = receipts[0].url;
        item.setAttribute('aria-label', `View receipt #${receipts[0].reference} for ${bucket.label}`);
      }

      const heading = document.createElement('div');
      heading.className = 'report-sales-day-heading';
      const date = document.createElement('strong');
      date.textContent = bucket.label;
      const transactions = document.createElement('span');
      transactions.textContent = receipts.length > 1
        ? `${Number(bucket.sales_count)} sales · View receipts`
        : `${Number(bucket.sales_count)} sale${Number(bucket.sales_count) === 1 ? '' : 's'}`;
      const revenue = document.createElement('strong');
      revenue.textContent = formatCurrency(bucket.revenue);
      heading.append(date, transactions, revenue);

      const track = document.createElement('div');
      track.className = 'report-sales-day-track';
      track.setAttribute('aria-hidden', 'true');
      const fill = document.createElement('span');
      const width = Math.min(100, Math.max(0, Number(bucket.revenue) / maximumRevenue * 100));
      fill.style.width = `${width}%`;
      track.append(fill);
      if (receipts.length === 1) {
        item.append(heading, track);
      } else {
        const summary = document.createElement('summary');
        summary.className = 'report-sales-day-summary';
        summary.append(heading, track);
        item.append(summary);

        const receiptList = document.createElement('div');
        receiptList.className = 'report-sales-receipts';
        receipts.forEach((receipt) => {
          const link = document.createElement('a');
          link.href = receipt.url;
          link.textContent = `Receipt #${receipt.reference} · ${receipt.buyer_name}`;
          receiptList.append(link);
        });
        item.append(receiptList);
      }
      list.append(item);
    });
    empty.hidden = activeBuckets.length > 0;
  };

  const updateFilter = async (filter) => {
    const card = document.querySelector(filter.card);
    const status = document.querySelector(filter.status);
    const state = getState(filter);
    if (!card || !status || (filter.trend !== 'sales-detail' && (!state.year || !state.month))) return;

    updateAllReportsExportLink();
    const previousController = controllers.get(filter.trend);
    if (previousController) previousController.abort();
    const controller = new AbortController();
    controllers.set(filter.trend, controller);
    updatePageUrl();
    setBusy(card, true);
    status.classList.remove('text-danger');
    status.textContent = `Loading ${getPeriodDescription(filter, state)}…`;

    if (filter.trend === 'sales') updateExportLink('[data-sales-trend-export]', 'sales', state, filter);
    if (filter.trend === 'environment') updateExportLink('[data-environment-export]', 'environment', state, filter);
    if (filter.trend === 'sales-detail') updateExportLink('[data-sales-detail-export]', 'sales', state, filter);

    try {
      const payload = await fetchTrend(filter.trend, state, controller.signal);
      if (controllers.get(filter.trend) !== controller) return;

      if (filter.trend === 'sales') {
        if (!Array.isArray(payload.labels) || !Array.isArray(payload.revenues)) {
          throw new Error('Revenue trend data was not returned.');
        }
        salesChart.data.labels = payload.labels;
        salesChart.data.datasets[0].data = payload.revenues.map(Number);
        salesChart.options.scales.x.ticks.maxTicksLimit = payload.period === 'yearly' ? 12 : 8;
        salesChart.update();
        document.querySelector('#report-sales-trend-period').textContent = payload.period_label;
        document.querySelector('#report-sales-trend-interval').textContent = payload.interval_label;
        status.textContent = `${payload.interval_label} loaded for ${payload.period_label}.`;
      } else if (filter.trend === 'environment') {
        if (!Array.isArray(payload.labels) || !Array.isArray(payload.temperatures) || !Array.isArray(payload.humidities)) {
          throw new Error('Environment trend data was not returned.');
        }
        environmentChart.data.labels = payload.labels;
        environmentChart.data.datasets[0].data = payload.temperatures;
        environmentChart.data.datasets[1].data = payload.humidities;
        environmentChart.options.scales.x.ticks.maxTicksLimit = payload.period === 'yearly' ? 12 : 8;
        environmentChart.update();
        document.querySelector('#report-environment-period').textContent = payload.period_label;
        document.querySelector('#report-environment-interval').textContent = payload.interval_label;
        document.querySelector('#report-environment-empty').hidden = Number(payload.reading_count) > 0;
        status.textContent = Number(payload.reading_count) > 0
          ? `${payload.interval_label} loaded for ${payload.period_label}.`
          : `No environment readings for ${payload.period_label}.`;
      } else {
        if (!Array.isArray(payload.buckets)) throw new Error('Sales detail data was not returned.');
        renderSalesDetail(payload);
        status.textContent = Number(payload.transactions) > 0
          ? `Sales detail loaded for ${payload.period_label}.`
          : `No sales were recorded in ${payload.period_label}.`;
      }
    } catch (error) {
      if (error.name !== 'AbortError' && controllers.get(filter.trend) === controller) {
        status.textContent = `Unable to update ${filter.trend === 'environment' ? 'environment' : 'sales'} data: ${error.message}`;
        status.classList.add('text-danger');
        console.error(error);
      }
    } finally {
      if (controllers.get(filter.trend) === controller) {
        controllers.delete(filter.trend);
        setBusy(card, false);
      }
    }
  };

  filters.forEach((filter) => {
    filter.form.addEventListener('change', (event) => {
      if (filter.trend !== 'sales-detail' && event.target.matches(`[name="${filter.periodParam}"]`)) {
        filter.form.dataset.reportPeriod = event.target.value;
        const monthControl = filter.form.querySelector('[data-report-month-control]');
        const monthSelect = monthControl.querySelector('select');
        const yearly = event.target.value === 'yearly';
        monthControl.setAttribute('aria-hidden', String(yearly));
        monthSelect.disabled = yearly;
      }
      updateFilter(filter);
    });
    filter.form.addEventListener('submit', (event) => {
      event.preventDefault();
      updateFilter(filter);
    });
  });

  const clearSalesDetailDates = document.querySelector('#report-sales-detail-clear');
  if (clearSalesDetailDates) {
    clearSalesDetailDates.addEventListener('click', (event) => {
      event.preventDefault();
      const salesDetail = filters.find((filter) => filter.trend === 'sales-detail');
      salesDetail.form.querySelector(`[name="${salesDetail.fromParam}"]`).value = '';
      salesDetail.form.querySelector(`[name="${salesDetail.toParam}"]`).value = '';
      updateFilter(salesDetail);
    });
  }
})();

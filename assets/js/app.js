if (window.lucide) {
  window.lucide.createIcons();
}

document.documentElement.classList.add('js');

const idleTimeoutMs = Number(document.body.dataset.sessionIdleTimeout) * 1000;
const sessionActivityUrl = document.body.dataset.sessionActivityUrl;
const sessionTimeoutUrl = document.body.dataset.sessionTimeoutUrl;
const sessionCsrfToken = document.body.dataset.sessionCsrfToken;
if (Number.isFinite(idleTimeoutMs) && idleTimeoutMs > 0 && sessionActivityUrl && sessionTimeoutUrl) {
  const activityStorageKey = 'swinotech-last-activity';
  const heartbeatIntervalMs = 60 * 1000;
  let lastActivityAt = Date.now();
  let lastStorageSyncAt = 0;
  let lastHeartbeatAt = Date.now();
  let activityTimer;
  let storageAvailable = true;

  try {
    window.localStorage.setItem(activityStorageKey, String(lastActivityAt));
    lastStorageSyncAt = lastActivityAt;
  } catch (error) {
    storageAvailable = false;
    console.warn('Idle timeout will not sync between tabs because local storage is unavailable.', error);
  }

  const getLastActivityAt = () => {
    if (storageAvailable) {
      try {
        const sharedActivityAt = Number(window.localStorage.getItem(activityStorageKey));
        if (Number.isFinite(sharedActivityAt) && sharedActivityAt > lastActivityAt) {
          lastActivityAt = sharedActivityAt;
        }
      } catch (error) {
        storageAvailable = false;
        console.warn('Idle timeout will not sync between tabs because local storage is unavailable.', error);
      }
    }
    return lastActivityAt;
  };

  const scheduleIdleTimeout = () => {
    window.clearTimeout(activityTimer);
    const remainingMs = idleTimeoutMs - (Date.now() - getLastActivityAt());
    if (remainingMs <= 0) {
      window.location.assign(sessionTimeoutUrl);
      return;
    }
    activityTimer = window.setTimeout(scheduleIdleTimeout, remainingMs);
  };

  const sendSessionHeartbeat = () => {
    lastHeartbeatAt = Date.now();
    fetch(sessionActivityUrl, {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' },
      body: new URLSearchParams({ csrf_token: sessionCsrfToken }),
      credentials: 'same-origin',
      keepalive: true,
    }).then((response) => {
      if (response.status === 401) {
        window.location.assign(sessionTimeoutUrl);
        return;
      }
      if (!response.ok) {
        throw new Error(`Session activity request failed with status ${response.status}.`);
      }
    }).catch((error) => {
      console.error('Unable to refresh the authenticated session activity.', error);
    });
  };

  const recordSessionActivity = () => {
    const now = Date.now();
    lastActivityAt = now;
    if (storageAvailable && now - lastStorageSyncAt >= 2000) {
      try {
        window.localStorage.setItem(activityStorageKey, String(now));
        lastStorageSyncAt = now;
      } catch (error) {
        storageAvailable = false;
        console.warn('Idle timeout will not sync between tabs because local storage is unavailable.', error);
      }
    }
    scheduleIdleTimeout();

    if (now - lastHeartbeatAt >= heartbeatIntervalMs) {
      sendSessionHeartbeat();
    }
  };

  window.addEventListener('storage', (event) => {
    if (event.key === activityStorageKey && event.newValue) {
      scheduleIdleTimeout();
    }
  });
  ['keydown', 'pointerdown', 'mousemove', 'scroll', 'touchstart', 'input'].forEach((eventName) => {
    window.addEventListener(eventName, recordSessionActivity, { passive: true });
  });
  scheduleIdleTimeout();
  sendSessionHeartbeat();
}

const sidebarKey = 'swinotech-sidebar-collapsed';
const sidebar = document.querySelector('.app-sidebar');
const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
if (sidebar && sidebarToggle) {
  const setSidebarCollapsed = (collapsed, persist = false) => {
    sidebar.classList.toggle('is-collapsed', collapsed);
    document.documentElement.classList.toggle('sidebar-collapsed', collapsed);
    sidebarToggle.setAttribute('aria-expanded', String(!collapsed));
    sidebarToggle.setAttribute('aria-label', collapsed ? 'Expand sidebar' : 'Collapse sidebar');
    const icon = sidebarToggle.querySelector('[data-lucide], svg');
    if (icon) {
      const replacement = document.createElement('i');
      replacement.setAttribute('data-lucide', collapsed ? 'panel-left-open' : 'panel-left-close');
      replacement.setAttribute('aria-hidden', 'true');
      icon.replaceWith(replacement);
    }
    if (persist) {
      try { window.localStorage.setItem(sidebarKey, String(collapsed)); } catch (error) { /* unavailable storage should not block the UI */ }
    }
    if (window.lucide) window.lucide.createIcons();
  };
  let initiallyCollapsed = false;
  try { initiallyCollapsed = window.localStorage.getItem(sidebarKey) === 'true'; } catch (error) { /* unavailable storage should not block the UI */ }
  setSidebarCollapsed(initiallyCollapsed);
  sidebarToggle.addEventListener('click', () => setSidebarCollapsed(!sidebar.classList.contains('is-collapsed'), true));
}

document.querySelectorAll('[data-chart-switch]').forEach((toggle) => {
  toggle.addEventListener('click', () => {
    const card = toggle.closest('.card');
    const bars = card?.querySelector('[data-population-bars]');
    const donut = card?.querySelector('[data-population-donut]');
    if (!bars || !donut) return;
    const showDonut = donut.hasAttribute('hidden');
    bars.toggleAttribute('hidden', showDonut);
    donut.toggleAttribute('hidden', !showDonut);
    toggle.setAttribute('aria-pressed', String(showDonut));
    toggle.textContent = showDonut ? 'Bar view' : 'Donut view';
  });
});

const themeKey = 'swinotech-theme';
const validThemes = new Set(['light', 'dark']);
const systemTheme = () => window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
const savedTheme = () => {
  try {
    const value = window.localStorage.getItem(themeKey);
    return validThemes.has(value) ? value : null;
  } catch (error) {
    return null;
  }
};

function updateThemeControls(theme) {
  document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
    const dark = theme === 'dark';
    toggle.setAttribute('aria-pressed', String(dark));
    toggle.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
    const label = toggle.querySelector('[data-theme-label]');
    if (label) label.textContent = dark ? 'Switch to light mode' : 'Enable dark mode';
    const icon = toggle.querySelector('[data-lucide], svg');
    if (icon) {
      const replacement = document.createElement('i');
      replacement.setAttribute('data-lucide', dark ? 'sun' : 'moon');
      replacement.setAttribute('aria-hidden', 'true');
      icon.replaceWith(replacement);
    }
  });
  if (window.lucide) window.lucide.createIcons();
}

function applyTheme(theme, persist = false) {
  document.documentElement.dataset.theme = theme;
  window.dispatchEvent(new CustomEvent('swinotech:themechange', { detail: { theme } }));
  if (persist) {
    try { window.localStorage.setItem(themeKey, theme); } catch (error) { /* unavailable storage should not block the UI */ }
  }
  updateThemeControls(theme);
}

applyTheme(savedTheme() || document.documentElement.dataset.theme || systemTheme());
document.querySelectorAll('[data-theme-toggle]').forEach((toggle) => {
  toggle.addEventListener('click', () => applyTheme(document.documentElement.dataset.theme === 'dark' ? 'light' : 'dark', true));
});
const mediaQuery = window.matchMedia('(prefers-color-scheme: dark)');
mediaQuery.addEventListener?.('change', () => { if (!savedTheme()) applyTheme(systemTheme()); });

const submitLoadingActions = [
  [/^mark all as read\b/i, 'Marking all as read...'],
  [/^mark as read\b/i, 'Marking as read...'],
  [/^open notification\b/i, 'Opening...'],
  [/^save\b/i, 'Saving...'],
  [/^create\b/i, 'Creating...'],
  [/^add\b/i, 'Adding...'],
  [/^delete\b/i, 'Deleting...'],
  [/^clear\b/i, 'Clearing...'],
  [/^transfer\b/i, 'Transferring...'],
  [/^record\b/i, 'Recording...'],
  [/^start\b/i, 'Starting...'],
  [/^confirm\b/i, 'Confirming...'],
  [/^archive\b/i, 'Archiving...'],
  [/^reactivate\b/i, 'Reactivating...'],
  [/^pair\b/i, 'Pairing...'],
  [/^unpair\b/i, 'Unpairing...'],
  [/^farrowed\b/i, 'Recording farrowing...'],
  [/^mark failed\b/i, 'Marking as failed...'],
  [/^mark\b/i, 'Updating...'],
  [/^update\b/i, 'Updating...'],
  [/^apply\b/i, 'Applying...'],
];
const activeSubmitForms = new Map();
const submitButtonLoadingStates = new WeakMap();

const resolveSubmitLoadingLabel = (sourceLabel) => {
  const normalizedLabel = sourceLabel.replace(/\s+/g, ' ').trim();
  const matchedAction = submitLoadingActions.find(([pattern]) => pattern.test(normalizedLabel));
  return matchedAction ? matchedAction[1] : 'Submitting...';
};

function beginSubmitLoading(form, button, submitter) {
  let state = submitButtonLoadingStates.get(button);
  if (!state) {
    const visibleLabel = button.innerText?.trim() || button.textContent.trim();
    const customLabel = button.dataset.loadingLabel?.trim();
    const sourceLabel = customLabel || button.getAttribute('aria-label')?.trim() || visibleLabel;
    const loadingLabel = customLabel || resolveSubmitLoadingLabel(sourceLabel);
    const status = document.createElement('span');
    status.className = 'visually-hidden';
    status.setAttribute('role', 'status');
    status.setAttribute('aria-live', 'polite');
    status.setAttribute('aria-atomic', 'true');
    form.append(status);

    const loadingIndicator = document.createElement('span');
    loadingIndicator.className = 'submit-button-loading';
    const spinner = document.createElement('progress');
    spinner.className = 'submit-loading-spinner';
    spinner.setAttribute('aria-label', loadingLabel);
    loadingIndicator.append(spinner);
    if (visibleLabel) {
      const loadingText = document.createElement('span');
      loadingText.setAttribute('aria-hidden', 'true');
      loadingText.textContent = loadingLabel;
      loadingIndicator.append(loadingText);
    }

    state = {
      button,
      form,
      originalChildren: Array.from(button.childNodes),
      originalDisabled: button.disabled,
      originalAriaLabel: button.getAttribute('aria-label'),
      originalAriaBusy: button.getAttribute('aria-busy'),
      loadingLabel,
      loadingIndicator,
      status,
      actionValue: null,
      isLoading: false,
    };
    submitButtonLoadingStates.set(button, state);
  }

  if (state.isLoading) return state;
  state.status.textContent = state.loadingLabel;
  state.button.replaceChildren(state.loadingIndicator);
  state.button.setAttribute('aria-busy', 'true');
  state.button.setAttribute('aria-label', state.loadingLabel);
  state.button.disabled = true;

  if (submitter === button && button.name) {
    const actionValue = document.createElement('input');
    actionValue.type = 'hidden';
    actionValue.name = button.name;
    actionValue.value = button.value;
    form.append(actionValue);
    state.actionValue = actionValue;
  }

  state.isLoading = true;
  return state;
}

function restoreSubmitLoading(state) {
  if (!state || !state.isLoading) return;
  state.button.replaceChildren(...state.originalChildren);
  state.button.disabled = state.originalDisabled;
  if (state.originalAriaLabel === null) state.button.removeAttribute('aria-label');
  else state.button.setAttribute('aria-label', state.originalAriaLabel);
  if (state.originalAriaBusy === null) state.button.removeAttribute('aria-busy');
  else state.button.setAttribute('aria-busy', state.originalAriaBusy);
  state.status.textContent = '';
  state.actionValue?.remove();
  state.actionValue = null;
  state.isLoading = false;
}

document.addEventListener('submit', (event) => {
  const form = event.target;
  if (!(form instanceof HTMLFormElement)) return;
  if (form.matches('[data-login-form], [data-notification-read-form], [data-notification-read-all-form]')) return;
  if (activeSubmitForms.has(form)) {
    event.preventDefault();
    return;
  }
  if (event.defaultPrevented || !(event.submitter instanceof HTMLButtonElement) || event.submitter.form !== form) return;

  const submitter = event.submitter;
  const method = submitter.hasAttribute('formmethod') ? submitter.formMethod : form.method;
  if ((method || 'get').toLowerCase() !== 'post') return;
  activeSubmitForms.set(form, beginSubmitLoading(form, submitter, submitter));
});

window.addEventListener('pageshow', (event) => {
  if (!event.persisted) return;
  activeSubmitForms.forEach((state) => restoreSubmitLoading(state));
  activeSubmitForms.clear();
});

const loginForm = document.querySelector('[data-login-form]');
if (loginForm) {
  const submitButton = loginForm.querySelector('[data-login-submit]');
  const submitLabel = loginForm.querySelector('[data-login-submit-label]');
  const submitIcon = loginForm.querySelector('[data-login-submit-icon]');
  const loadingIndicator = loginForm.querySelector('[data-login-submit-loading]');
  const loadingStatus = loginForm.querySelector('[data-login-submit-status]');
  if (!submitButton || !submitLabel || !submitIcon || !loadingIndicator || !loadingStatus) {
    console.error('Login form loading indicator markup is incomplete.');
  } else {
    loginForm.addEventListener('submit', () => {
      submitButton.disabled = true;
      submitButton.setAttribute('aria-busy', 'true');
      submitButton.setAttribute('aria-label', 'Signing in...');
      submitLabel.hidden = true;
      submitIcon.hidden = true;
      loadingIndicator.hidden = false;
      loadingStatus.textContent = 'Signing in...';
    });
  }
}

document.querySelectorAll('.content > *, .login-card, .login-brand > div').forEach((element, index) => {
  element.classList.add('reveal');
  element.style.setProperty('--reveal-delay', `${Math.min(index, 6) * 55}ms`);
});

const confirmationModalElement = document.getElementById('confirmation-modal');
const confirmationModalMessage = document.getElementById('confirmation-modal-message');
const confirmationModalSubmit = document.getElementById('confirmation-modal-submit');
const confirmationModalCancel = document.getElementById('confirmation-modal-cancel');
if (confirmationModalElement && confirmationModalMessage && confirmationModalSubmit) {
  let confirmedAction = null;
  const closeConfirmation = () => {
    confirmedAction = null;
    confirmationModalElement.classList.add('is-closing');
    window.setTimeout(() => {
      confirmationModalElement.close();
      confirmationModalElement.classList.remove('is-closing');
    }, 150);
  };
  document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-confirm-dialog]');
    if (!trigger) return;
    event.preventDefault();
    confirmedAction = trigger;
    confirmationModalMessage.textContent = trigger.dataset.confirmDialog;
    confirmationModalSubmit.textContent = trigger.dataset.confirmAction || 'Continue';
    confirmationModalElement.showModal();
  });
  confirmationModalSubmit.addEventListener('click', () => {
    if (!confirmedAction) return;
    const action = confirmedAction;
    confirmedAction = null;
    confirmationModalElement.classList.add('is-closing');
    window.setTimeout(() => {
      confirmationModalElement.close();
      confirmationModalElement.classList.remove('is-closing');
    }, 150);
    if (action.form) {
      action.form.requestSubmit(action);
    } else if (action.href) {
      window.location.assign(action.href);
    }
  });
  confirmationModalCancel.addEventListener('click', closeConfirmation);
  confirmationModalElement.addEventListener('cancel', (event) => {
    event.preventDefault();
    closeConfirmation();
  });
  confirmationModalElement.addEventListener('close', () => { confirmedAction = null; });
}

document.querySelectorAll('[data-select-all]').forEach((selectAll) => {
  const group = selectAll.dataset.selectAll;
  const items = () => document.querySelectorAll(`[data-select-item="${group}"]`);
  selectAll.addEventListener('change', () => {
    items().forEach((item) => { item.checked = selectAll.checked; });
  });
  document.addEventListener('change', (event) => {
    if (!event.target.matches(`[data-select-item="${group}"]`)) return;
    const currentItems = [...items()];
    selectAll.checked = currentItems.length > 0 && currentItems.every((entry) => entry.checked);
    selectAll.indeterminate = currentItems.some((entry) => entry.checked) && !selectAll.checked;
  });
});

const auditChangeModal = document.getElementById('audit-change-modal');
const auditChangeAction = document.getElementById('audit-change-action');
const auditChangeBefore = document.getElementById('audit-change-before');
const auditChangeAfter = document.getElementById('audit-change-after');
const auditChangeClose = document.getElementById('audit-change-close');
if (auditChangeModal && auditChangeAction && auditChangeBefore && auditChangeAfter && auditChangeClose) {
  const parseAuditValue = (value) => {
    const rawValue = String(value || 'Not available').trim();
    try {
      const snapshot = JSON.parse(rawValue);
      if (snapshot && typeof snapshot === 'object' && !Array.isArray(snapshot)) {
        return Object.entries(snapshot).map(([label, detail]) => ({
          label,
          value: detail === null || detail === undefined ? 'Not available' : String(detail)
        }));
      }
    } catch {
      // Older audit rows use a semicolon-delimited format.
    }
    return rawValue
      .split(';')
      .map((entry) => entry.trim())
      .filter(Boolean)
      .map((entry) => {
        const separator = entry.indexOf(':');
        return {
          label: separator > 0 ? entry.slice(0, separator).trim() : '',
          value: separator > 0 ? entry.slice(separator + 1).trim() : entry
        };
      });
  };
  const renderAuditValue = (container, entries, changedLabels) => {
    container.replaceChildren();
    entries.forEach((entry) => {
      const row = document.createElement('div');
      row.className = 'audit-change-row';
      if (entry.label) {
        const label = document.createElement('span');
        label.textContent = entry.label;
        const detail = document.createElement('strong');
        if (changedLabels.has(entry.label.toLowerCase())) {
          row.classList.add('is-changed');
          const dot = document.createElement('span');
          dot.className = 'audit-change-dot';
          dot.setAttribute('aria-hidden', 'true');
          detail.append(dot, document.createTextNode(entry.value));
        } else {
          detail.textContent = entry.value;
        }
        row.append(label, detail);
      } else {
        row.textContent = entry.value;
      }
      container.appendChild(row);
    });
  };
  const closeAuditChange = () => auditChangeModal.close();
  document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-change-dialog]');
    if (!trigger) return;
    const beforeEntries = parseAuditValue(trigger.dataset.changeBefore);
    const afterEntries = parseAuditValue(trigger.dataset.changeAfter);
    const beforeByLabel = new Map(beforeEntries.map((entry) => [entry.label.toLowerCase(), entry.value]));
    const afterByLabel = new Map(afterEntries.map((entry) => [entry.label.toLowerCase(), entry.value]));
    const changedLabels = new Set(
      [...new Set([...beforeByLabel.keys(), ...afterByLabel.keys()])]
        .filter((label) => label && beforeByLabel.get(label) !== afterByLabel.get(label))
    );
    auditChangeAction.textContent = trigger.dataset.changeAction || 'Record change';
    renderAuditValue(auditChangeBefore, beforeEntries, changedLabels);
    renderAuditValue(auditChangeAfter, afterEntries, changedLabels);
    auditChangeModal.showModal();
  });
  auditChangeClose.addEventListener('click', closeAuditChange);
  auditChangeModal.addEventListener('cancel', (event) => {
    event.preventDefault();
    closeAuditChange();
  });
}

const popupTimers = new WeakMap();
const updateNotificationListHeights = () => {
  document.querySelectorAll('.notification-list--scrollable').forEach((list) => {
    const items = Array.from(list.children)
      .filter((item) => item.hasAttribute('data-notification'))
      .slice(0, 5);
    if (!items.length || list.getClientRects().length === 0) {
      list.style.removeProperty('--notification-visible-height');
      return;
    }
    const gap = Number.parseFloat(window.getComputedStyle(list).rowGap) || 0;
    const height = items.reduce(
      (total, item) => total + item.getBoundingClientRect().height,
      gap * (items.length - 1)
    );
    list.style.setProperty('--notification-visible-height', `${height}px`);
  });
};
updateNotificationListHeights();
window.addEventListener('resize', updateNotificationListHeights);

const notificationItemsPerPage = 5;
const reserveNotificationPageHeight = (list, items) => {
  if (!items.length || list.getClientRects().length === 0) {
    list.style.removeProperty('--notification-page-height');
    return;
  }

  const hiddenStates = items.map((item) => item.hidden);
  items.forEach((item) => { item.hidden = false; });
  const gap = Number.parseFloat(window.getComputedStyle(list).rowGap) || 0;
  const heights = items.map((item) => item.getBoundingClientRect().height);
  items.forEach((item, index) => { item.hidden = hiddenStates[index]; });

  let maxPageHeight = 0;
  for (let start = 0; start < heights.length; start += notificationItemsPerPage) {
    const pageHeights = heights.slice(start, start + notificationItemsPerPage);
    const pageHeight = pageHeights.reduce((total, height) => total + height, 0)
      + gap * Math.max(0, pageHeights.length - 1);
    maxPageHeight = Math.max(maxPageHeight, pageHeight);
  }
  list.style.setProperty('--notification-page-height', `${maxPageHeight}px`);
};
const updateNotificationPagination = () => {
  document.querySelectorAll('[data-notification-pagination]').forEach((container) => {
    const list = container.querySelector('[data-notification-page-list]');
    const controls = container.querySelector('[data-notification-page-controls]');
    const previous = container.querySelector('[data-notification-page-step="-1"]');
    const next = container.querySelector('[data-notification-page-step="1"]');
    const status = container.querySelector('[data-notification-page-status]');
    if (!list || !controls || !previous || !next || !status) {
      console.error('Notification pagination markup is incomplete.');
      return;
    }

    const items = Array.from(list.children).filter((item) => item.hasAttribute('data-notification'));
    reserveNotificationPageHeight(list, items);
    const pageCount = Math.max(1, Math.ceil(items.length / notificationItemsPerPage));
    const requestedPage = Number.parseInt(container.dataset.notificationPage || '0', 10);
    const page = Math.min(Math.max(Number.isInteger(requestedPage) ? requestedPage : 0, 0), pageCount - 1);
    const firstItem = page * notificationItemsPerPage;
    container.dataset.notificationPage = String(page);
    items.forEach((item, index) => {
      item.hidden = index < firstItem || index >= firstItem + notificationItemsPerPage;
    });

    controls.hidden = items.length <= notificationItemsPerPage;
    previous.disabled = page === 0;
    next.disabled = page >= pageCount - 1;
    status.textContent = items.length
      ? `Showing ${firstItem + 1}-${Math.min(firstItem + notificationItemsPerPage, items.length)} of ${items.length}`
      : 'No unread notifications';
  });
};
document.querySelectorAll('[data-notification-pagination]').forEach((container) => {
  container.addEventListener('click', (event) => {
    const button = event.target.closest('[data-notification-page-step]');
    if (!button || !container.contains(button) || button.disabled) return;
    const pageStep = Number(button.dataset.notificationPageStep);
    const currentPage = Number.parseInt(container.dataset.notificationPage || '0', 10);
    container.dataset.notificationPage = String(Math.max(0, currentPage + pageStep));
    updateNotificationPagination();
  });
});
updateNotificationPagination();
let notificationPaginationResizeFrame = 0;
window.addEventListener('resize', () => {
  if (notificationPaginationResizeFrame) return;
  notificationPaginationResizeFrame = window.requestAnimationFrame(() => {
    notificationPaginationResizeFrame = 0;
    updateNotificationPagination();
  });
});

const defaultTableItemsPerPage = 15;
const reserveTablePageHeight = (list, items, itemsPerPage) => {
  if (items.length <= itemsPerPage || list.getClientRects().length === 0) {
    list.style.removeProperty('--table-page-height');
    return;
  }

  const hiddenStates = items.map((item) => item.hidden);
  items.forEach((item) => { item.hidden = false; });
  const table = list.querySelector('table');
  const headerHeight = table?.tHead?.getBoundingClientRect().height || 0;
  const rowHeights = items.map((item) => item.getBoundingClientRect().height);
  items.forEach((item, index) => { item.hidden = hiddenStates[index]; });

  let maxPageHeight = 0;
  for (let start = 0; start < rowHeights.length; start += itemsPerPage) {
    const pageHeight = rowHeights
      .slice(start, start + itemsPerPage)
      .reduce((total, height) => total + height, 0);
    maxPageHeight = Math.max(maxPageHeight, pageHeight);
  }
  list.style.setProperty('--table-page-height', `${Math.ceil(headerHeight + maxPageHeight)}px`);
};

const updateTablePagination = () => {
  document.querySelectorAll('[data-table-pagination]').forEach((container) => {
    const list = container.querySelector('[data-table-page-list]');
    const controls = container.querySelector('[data-table-page-controls]');
    const previous = container.querySelector('[data-table-page-step="-1"]');
    const next = container.querySelector('[data-table-page-step="1"]');
    const status = container.querySelector('[data-table-page-status]');
    if (!list || !controls || !previous || !next || !status) {
      console.error('Table pagination markup is incomplete.');
      return;
    }

    const items = Array.from(list.querySelectorAll('tbody > tr[data-table-page-item]'));
    const configuredPageSize = Number(container.dataset.tablePageSize);
    const itemsPerPage = Number.isInteger(configuredPageSize) && configuredPageSize > 0
      ? configuredPageSize
      : defaultTableItemsPerPage;
    reserveTablePageHeight(list, items, itemsPerPage);
    const pageCount = Math.max(1, Math.ceil(items.length / itemsPerPage));
    const requestedPage = Number.parseInt(container.dataset.tablePage || '0', 10);
    const page = Math.min(Math.max(Number.isInteger(requestedPage) ? requestedPage : 0, 0), pageCount - 1);
    const firstItem = page * itemsPerPage;
    container.dataset.tablePage = String(page);
    items.forEach((item, index) => {
      item.hidden = index < firstItem || index >= firstItem + itemsPerPage;
    });

    controls.hidden = items.length <= itemsPerPage;
    previous.disabled = page === 0;
    next.disabled = page >= pageCount - 1;
    const statusText = items.length
      ? `Showing ${firstItem + 1}-${Math.min(firstItem + itemsPerPage, items.length)} of ${items.length}`
      : 'No records to display';
    if (status.textContent !== statusText) status.textContent = statusText;
  });
};

document.addEventListener('click', (event) => {
  const button = event.target.closest('[data-table-page-step]');
  const container = button?.closest('[data-table-pagination]');
  if (!container || button.disabled) return;
  const pageStep = Number(button.dataset.tablePageStep);
  const currentPage = Number.parseInt(container.dataset.tablePage || '0', 10);
  container.dataset.tablePage = String(Math.max(0, currentPage + pageStep));
  updateTablePagination();
});
window.refreshTablePagination = updateTablePagination;
updateTablePagination();
let tablePaginationResizeFrame = 0;
window.addEventListener('resize', () => {
  if (tablePaginationResizeFrame) return;
  tablePaginationResizeFrame = window.requestAnimationFrame(() => {
    tablePaginationResizeFrame = 0;
    updateTablePagination();
  });
});

const setPopupState = (popover, toggle, open) => {
  const timer = popupTimers.get(popover);
  if (timer) window.clearTimeout(timer);
  toggle.setAttribute('aria-expanded', String(open));
  if (open) {
    popover.removeAttribute('hidden');
    popover.classList.remove('is-closing');
    window.requestAnimationFrame(() => popover.classList.add('is-open'));
    return;
  }
  popover.classList.remove('is-open');
  popover.classList.add('is-closing');
  popupTimers.set(popover, window.setTimeout(() => {
    popover.setAttribute('hidden', '');
    popover.classList.remove('is-closing');
  }, 220));
};
const closeAlertMenus = () => {
  document.querySelectorAll('[data-alert-menu]').forEach((menu) => {
    const toggle = menu.parentElement.querySelector('[data-alert-toggle]');
    if (toggle) setPopupState(menu, toggle, false);
  });
};
const closeCalendarPopovers = () => {
  document.querySelectorAll('[data-calendar-popover]').forEach((popover) => {
    const toggle = popover.parentElement.querySelector('[data-calendar-toggle]');
    if (toggle) setPopupState(popover, toggle, false);
  });
};
const closeAccountMenus = () => {
  document.querySelectorAll('[data-account-menu]').forEach((menu) => {
    const toggle = menu.parentElement.querySelector('[data-account-toggle]');
    if (toggle) setPopupState(menu, toggle, false);
  });
};

document.querySelectorAll('[data-alert-toggle]').forEach((toggle) => {
  const menu = toggle.parentElement.querySelector('[data-alert-menu]');
  if (!menu) return;
  toggle.addEventListener('click', (event) => {
    event.stopPropagation();
    const open = menu.hasAttribute('hidden');
    if (open) closeCalendarPopovers();
    setPopupState(menu, toggle, open);
    if (open) window.requestAnimationFrame(updateNotificationListHeights);
  });

  document.querySelectorAll('[data-account-toggle]').forEach((toggle) => {
    const menu = toggle.parentElement.querySelector('[data-account-menu]');
    if (!menu) return;
    toggle.addEventListener('click', (event) => {
      event.stopPropagation();
      const open = menu.hasAttribute('hidden');
      if (open) {
        closeAlertMenus();
        closeCalendarPopovers();
      }
      setPopupState(menu, toggle, open);
    });
    menu.addEventListener('click', (event) => event.stopPropagation());
  });

  menu.addEventListener('click', (event) => event.stopPropagation());
});

document.addEventListener('submit', async (event) => {
  const form = event.target.closest('[data-notification-read-form]');
  if (!form) return;
  event.preventDefault();
  if (activeSubmitForms.has(form)) return;
  const button = form.querySelector('button[type="submit"]');
  const errorMessage = form.querySelector('[data-notification-error]');
  const notificationId = form.closest('[data-notification]')?.dataset.notificationId;
  if (!button || !errorMessage || !notificationId) return;
  const loadingState = beginSubmitLoading(form, button, event.submitter);
  activeSubmitForms.set(form, loadingState);
  errorMessage.textContent = '';

  try {
    const response = await fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: { Accept: 'application/json' }
    });
    const result = await response.json();
    if (!response.ok || !result.success) throw new Error('Unable to mark this notification as read.');

    document.querySelectorAll('[data-notification]').forEach((item) => {
      if (item.dataset.notificationId === notificationId) item.remove();
    });
    updateNotificationListHeights();
    updateNotificationPagination();
    let remainingUnread = 0;
    document.querySelectorAll('[data-notification-count]').forEach((count) => {
      remainingUnread = Math.max(0, (Number(count.textContent) || 0) - 1);
      count.textContent = String(remainingUnread);
    });
    document.querySelectorAll('.alert-count[data-notification-count]').forEach((badge) => {
      badge.hidden = Number(badge.textContent) === 0;
    });
    if (remainingUnread === 0) {
      document.querySelectorAll('[data-notification-read-all-form]').forEach((form) => { form.hidden = true; });
    }
    document.querySelectorAll('.notification-list').forEach((list) => {
      const emptyState = list.querySelector('[data-notification-empty]');
      if (!emptyState) return;
      const noVisibleItems = list.querySelector('[data-notification]') === null;
      emptyState.hidden = !noVisibleItems;
      if (noVisibleItems) {
        emptyState.textContent = remainingUnread > 0
          ? 'More unread notifications are available. Refresh to see the latest list.'
          : 'No unread notifications.';
      }
    });
    activeSubmitForms.delete(form);
  } catch (error) {
    console.error(error);
    errorMessage.textContent = 'Could not mark this notification as read. Please try again.';
    restoreSubmitLoading(loadingState);
    activeSubmitForms.delete(form);
  }
});

document.addEventListener('submit', async (event) => {
  const form = event.target.closest('[data-notification-read-all-form]');
  if (!form) return;
  event.preventDefault();
  if (activeSubmitForms.has(form)) return;
  const button = form.querySelector('button[type="submit"]');
  const errorMessage = form.querySelector('[data-notification-all-error]');
  if (!button || !errorMessage) return;
  const loadingState = beginSubmitLoading(form, button, event.submitter);
  activeSubmitForms.set(form, loadingState);
  errorMessage.textContent = '';

  try {
    const response = await fetch(form.action, {
      method: 'POST',
      body: new FormData(form),
      headers: { Accept: 'application/json' }
    });
    const result = await response.json();
    if (!response.ok || !result.success) throw new Error('Unable to mark all notifications as read.');

    document.querySelectorAll('[data-notification]').forEach((item) => item.remove());
    updateNotificationListHeights();
    updateNotificationPagination();
    document.querySelectorAll('[data-notification-count]').forEach((count) => { count.textContent = '0'; });
    document.querySelectorAll('.alert-count[data-notification-count]').forEach((badge) => { badge.hidden = true; });
    document.querySelectorAll('[data-notification-read-all-form]').forEach((readAllForm) => { readAllForm.hidden = true; });
    document.querySelectorAll('[data-notification-empty]').forEach((emptyState) => {
      emptyState.textContent = 'No unread notifications.';
      emptyState.hidden = false;
    });
    activeSubmitForms.delete(form);
  } catch (error) {
    console.error(error);
    errorMessage.textContent = 'Could not mark all notifications as read. Please try again.';
    restoreSubmitLoading(loadingState);
    activeSubmitForms.delete(form);
  }
});

const calendarDateKey = (date) => {
  const year = date.getFullYear();
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const day = String(date.getDate()).padStart(2, '0');
  return `${year}-${month}-${day}`;
};
const calendarDateFromKey = (value) => {
  const [year, month, day] = value.split('-').map(Number);
  return new Date(year, month - 1, day);
};
const calendarDateFormatter = new Intl.DateTimeFormat(undefined, { month: 'long', day: 'numeric', year: 'numeric' });
const calendarMonthFormatter = new Intl.DateTimeFormat(undefined, { month: 'long', year: 'numeric' });
const escapeCalendarText = (value) => String(value).replace(/[&<>"']/g, (character) => ({
  '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
}[character]));

document.querySelectorAll('[data-calendar]').forEach((calendar) => {
  let events = [];
  try {
    events = JSON.parse(calendar.dataset.calendarEvents || '[]');
  } catch (error) {
    console.error('Unable to load calendar reminders.', error);
  }
  const eventsByDate = new Map();
  events.forEach((event) => {
    const date = event.event_date;
    if (!date) return;
    if (!eventsByDate.has(date)) eventsByDate.set(date, []);
    eventsByDate.get(date).push(event);
  });
  const popover = calendar.querySelector('[data-calendar-popover]');
  const toggle = calendar.querySelector('[data-calendar-toggle]');
  const grid = calendar.querySelector('[data-calendar-grid]');
  const monthLabel = calendar.querySelector('[data-calendar-month]');
  const title = calendar.querySelector('[data-calendar-title]');
  const selectedDateLabel = calendar.querySelector('[data-calendar-selected-date]');
  const eventsList = calendar.querySelector('[data-calendar-events-list]');
  const today = new Date();
  let monthCursor = new Date(today.getFullYear(), today.getMonth(), 1);
  let selectedDate = calendarDateKey(today);

  const render = (direction = 0) => {
    monthLabel.textContent = calendarMonthFormatter.format(monthCursor);
    title.textContent = 'Farm calendar';
    const firstDayOffset = (monthCursor.getDay() + 6) % 7;
    const daysInMonth = new Date(monthCursor.getFullYear(), monthCursor.getMonth() + 1, 0).getDate();
    const totalCells = Math.ceil((firstDayOffset + daysInMonth) / 7) * 7;
    grid.innerHTML = '';
    grid.classList.remove('is-month-prev', 'is-month-next');
    for (let index = 0; index < totalCells; index += 1) {
      const date = new Date(monthCursor.getFullYear(), monthCursor.getMonth(), index - firstDayOffset + 1);
      const key = calendarDateKey(date);
      const dayEvents = eventsByDate.get(key) || [];
      const eventTypes = new Set(dayEvents.map((event) => event.event_type));
      const eventIndicators = [
        ...(eventTypes.has('farrowing') ? ['<i class="calendar-event-dot calendar-event-dot--farrowing"></i>'] : []),
        ...(eventTypes.has('category_change') ? ['<i class="calendar-event-dot calendar-event-dot--category-change"></i>'] : [])
      ].join('');
      const day = document.createElement('button');
      day.type = 'button';
      day.className = 'calendar-day';
      if (date.getMonth() !== monthCursor.getMonth()) day.classList.add('is-adjacent');
      if (key === calendarDateKey(today)) day.classList.add('is-today');
      if (key === selectedDate) day.classList.add('is-selected');
      day.setAttribute('role', 'gridcell');
      const reminderDescriptions = [];
      const farrowingCount = dayEvents.filter((event) => event.event_type === 'farrowing').length;
      const categoryChangeCount = dayEvents.filter((event) => event.event_type === 'category_change').length;
      if (farrowingCount) reminderDescriptions.push(`${farrowingCount} farrowing reminder${farrowingCount === 1 ? '' : 's'}`);
      if (categoryChangeCount) reminderDescriptions.push(`${categoryChangeCount} category change reminder${categoryChangeCount === 1 ? '' : 's'}`);
      day.setAttribute('aria-label', `${calendarDateFormatter.format(date)}${reminderDescriptions.length ? `, ${reminderDescriptions.join(', ')}` : ''}`);
      day.setAttribute('aria-selected', String(key === selectedDate));
      day.dataset.calendarDate = key;
      day.innerHTML = `<span>${date.getDate()}</span>${eventIndicators ? `<span class="calendar-event-indicators" aria-hidden="true">${eventIndicators}</span>` : ''}`;
      grid.appendChild(day);
    }
    if (direction) {
      grid.classList.add(direction < 0 ? 'is-month-prev' : 'is-month-next');
      window.setTimeout(() => grid.classList.remove('is-month-prev', 'is-month-next'), 260);
    }
    const selectedDateObject = calendarDateFromKey(selectedDate);
    selectedDateLabel.textContent = calendarDateFormatter.format(selectedDateObject);
    const selectedEvents = eventsByDate.get(selectedDate) || [];
    eventsList.innerHTML = selectedEvents.length
      ? selectedEvents.map((event) => {
        const isCategoryChange = event.event_type === 'category_change';
        const reminderTitle = isCategoryChange ? 'Category change due' : 'Farrowing reminder';
        const subject = isCategoryChange ? 'Piglet' : 'Sow';
        const dateLabel = calendarDateFormatter.format(calendarDateFromKey(event.event_date));
        const icon = isCategoryChange ? 'piggy-bank' : 'heart-pulse';
        const eventClass = isCategoryChange ? ' calendar-event-item--category-change' : '';
        const datePrefix = isCategoryChange ? 'Due' : 'Expected';
        return `<a class="calendar-event-item${eventClass}" href="${escapeCalendarText(event.edit_href)}"><i data-lucide="${icon}" aria-hidden="true"></i><span><strong>${reminderTitle}</strong><small>${subject} ${escapeCalendarText(event.tag_number)} · ${datePrefix} ${escapeCalendarText(dateLabel)}</small></span></a>`;
      }).join('')
      : '<p class="calendar-empty">No farm reminders for this day.</p>';
    if (window.lucide) window.lucide.createIcons();
  };

  const setOpen = (open) => {
    setPopupState(popover, toggle, open);
    if (open) render();
  };

  toggle.addEventListener('click', (event) => {
    event.stopPropagation();
    const open = popover.hasAttribute('hidden');
    if (open) closeAlertMenus();
    setOpen(open);
  });
  popover.addEventListener('click', (event) => {
    event.stopPropagation();
    const day = event.target.closest('[data-calendar-date]');
    if (day) {
      selectedDate = day.dataset.calendarDate;
      const date = calendarDateFromKey(selectedDate);
      monthCursor = new Date(date.getFullYear(), date.getMonth(), 1);
      render();
    }
    if (event.target.closest('[data-calendar-close]')) setOpen(false);
    if (event.target.closest('[data-calendar-prev]')) {
      monthCursor.setMonth(monthCursor.getMonth() - 1);
      render(-1);
    }
    if (event.target.closest('[data-calendar-next]')) {
      monthCursor.setMonth(monthCursor.getMonth() + 1);
      render(1);
    }
  });
  render();
});

document.addEventListener('click', () => {
  closeAlertMenus();
  closeCalendarPopovers();
  closeAccountMenus();
  document.querySelectorAll('[data-filter-select] .filter-select-menu.is-open').forEach((menu) => {
    menu.classList.remove('is-open');
    window.setTimeout(() => menu.setAttribute('hidden', ''), 180);
    const toggle = menu.parentElement.querySelector('[data-filter-select-toggle]');
    if (toggle) toggle.setAttribute('aria-expanded', 'false');
  });
});
document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;
  closeAlertMenus();
  closeAccountMenus();
  document.querySelectorAll('[data-calendar-popover]').forEach((popover) => {
    if (!popover.hasAttribute('hidden')) {
      const toggle = popover.parentElement.querySelector('[data-calendar-toggle]');
      if (toggle) setPopupState(popover, toggle, false);
      if (toggle) toggle.focus();
    }
  });
});

function bindFilterSelects() {
  document.querySelectorAll('[data-filter-select]').forEach((select) => {
    if (select.dataset.bound) return;
    select.dataset.bound = 'true';
    const toggle = select.querySelector('[data-filter-select-toggle]');
    const menu = select.querySelector('.filter-select-menu');
    const input = select.querySelector('input[type="hidden"]');
    if (!toggle || !menu || !input) return;
    const required = select.dataset.required === 'true';
    const validationError = select.querySelector('[data-filter-select-error]');
    const originalDescription = toggle.getAttribute('aria-describedby');
    let validationAttempted = false;
    const updateRequiredState = () => {
      if (!required) return true;
      const invalid = input.value === '';
      const showError = validationAttempted && invalid;
      toggle.setAttribute('aria-invalid', String(showError));
      if (validationError) {
        validationError.hidden = !showError;
        if (showError) {
          toggle.setAttribute('aria-describedby', [originalDescription, validationError.id].filter(Boolean).join(' '));
        } else if (originalDescription) {
          toggle.setAttribute('aria-describedby', originalDescription);
        } else {
          toggle.removeAttribute('aria-describedby');
        }
      }
      return !invalid;
    };
    if (required) {
      updateRequiredState();
      const form = select.closest('form');
      if (form) {
        form.addEventListener('submit', (event) => {
          validationAttempted = true;
          if (!updateRequiredState()) {
            event.preventDefault();
            toggle.focus();
          }
        });
      }
    }
    let closeTimer;
    const close = () => {
      window.clearTimeout(closeTimer);
      menu.classList.remove('is-open');
      closeTimer = window.setTimeout(() => menu.setAttribute('hidden', ''), 180);
      toggle.setAttribute('aria-expanded', 'false');
    };
    const open = () => {
      window.clearTimeout(closeTimer);
      menu.removeAttribute('hidden');
      window.requestAnimationFrame(() => menu.classList.add('is-open'));
      toggle.setAttribute('aria-expanded', 'true');
    };
    toggle.addEventListener('click', (event) => {
      event.stopPropagation();
      if (menu.hasAttribute('hidden')) open();
      else close();
    });
    menu.addEventListener('click', (event) => {
      event.stopPropagation();
      const option = event.target.closest('[data-filter-option]');
      if (!option) return;
      input.value = option.dataset.filterOption || '';
      input.dispatchEvent(new Event('change', { bubbles: true }));
      if (required && validationAttempted) updateRequiredState();
      const selectedLabel = toggle.querySelector('[data-filter-select-label]');
      if (selectedLabel) {
        selectedLabel.textContent = option.dataset.filterLabel || option.textContent.trim();
      } else if (toggle.firstChild && toggle.firstChild.nodeType === Node.TEXT_NODE) {
        toggle.firstChild.textContent = option.textContent.trim();
      }
      menu.querySelectorAll('[data-filter-option]').forEach((item) => item.setAttribute('aria-selected', String(item === option)));
      close();
      select.closest('form')?.dispatchEvent(new Event('filterchange', { bubbles: true }));
    });
    select.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') close();
    });
  });
}

document.addEventListener('filterchange', (event) => {
  const form = event.target;
  if (form instanceof HTMLFormElement && form.matches('form[data-auto-submit-filter]')) {
    form.requestSubmit();
  }
});

async function refreshFilteredList(form, url) {
  const target = document.querySelector('.table-shell');
  if (!target) return;
  form.classList.add('is-loading');
  try {
    const response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    if (!response.ok) throw new Error(`Filter request failed (${response.status})`);
    const html = await response.text();
    const parsed = new DOMParser().parseFromString(html, 'text/html');
    const replacement = parsed.querySelector('.table-shell');
    if (!replacement) throw new Error('Filtered response did not contain a results table.');
    target.replaceWith(replacement);
    const nextForm = parsed.querySelector('.filter-bar');
    if (nextForm) form.replaceWith(nextForm);
    window.history.replaceState({}, '', url.toString());
    bindAjaxFilters();
  } catch (error) {
    console.error(error);
    let message = form.parentElement.querySelector('[data-filter-error]');
    if (!message) {
      message = document.createElement('div');
      message.dataset.filterError = 'true';
      message.className = 'alert alert-danger mt-2';
      message.setAttribute('role', 'alert');
      form.insertAdjacentElement('afterend', message);
    }
    message.textContent = 'Unable to apply this filter. Please try again.';
  } finally {
    form.classList.remove('is-loading');
  }
}

function bindPigFilter() {
  const form = document.querySelector('[data-pig-filter]');
  if (!form || !document.querySelector('#pig-results') || form.dataset.ajaxBound) return;
  form.dataset.ajaxBound = 'true';
  let request;
  let timer;

  const update = async (url) => {
    if (request) request.abort();
    request = new AbortController();
    const currentResults = document.querySelector('#pig-results');
    if (!currentResults) return;
    currentResults.setAttribute('aria-busy', 'true');
    currentResults.classList.add('is-updating');
    form.classList.add('is-loading');
    const status = form.querySelector('[data-pig-filter-status]');
    if (status) status.textContent = 'Updating inventory…';
    try {
      const response = await fetch(url, {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        signal: request.signal
      });
      if (!response.ok) throw new Error(`Pig filter request failed (${response.status})`);
      const parsed = new DOMParser().parseFromString(await response.text(), 'text/html');
      const replacement = parsed.querySelector('#pig-results');
      if (!replacement) {
        window.location.assign(url.toString());
        return;
      }
      replacement.style.minHeight = `${currentResults.offsetHeight}px`;
      currentResults.replaceWith(replacement);
      updateTablePagination();
      replacement.classList.add('is-entering');
      window.requestAnimationFrame(() => replacement.classList.remove('is-entering'));
      window.history.replaceState({}, '', url.toString());
      if (status) status.textContent = 'Inventory updated.';
      bindPigFilter();
      if (window.lucide) window.lucide.createIcons();
    } catch (error) {
      if (error.name !== 'AbortError') {
        console.error(error);
        if (status) status.textContent = 'Unable to update inventory. Try again.';
      }
    } finally {
      form.classList.remove('is-loading');
      const latestResults = document.querySelector('#pig-results');
      if (latestResults) latestResults.setAttribute('aria-busy', 'false');
    }
  };

  const buildUrl = () => {
    const url = new URL(form.action, window.location.href);
    new FormData(form).forEach((value, key) => {
      if (value) url.searchParams.set(key, value);
      else url.searchParams.delete(key);
    });
    if (!url.searchParams.has('status')) url.searchParams.set('status', 'active');
    return url;
  };

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    update(buildUrl());
  });
  form.querySelector('[name="category"]').addEventListener('change', () => update(buildUrl()));
  form.querySelector('[name="search"]').addEventListener('input', () => {
    window.clearTimeout(timer);
    timer = window.setTimeout(() => update(buildUrl()), 300);
  });
  form.querySelector('[name="status"]').addEventListener('change', () => update(buildUrl()));
  form.addEventListener('filterchange', () => update(buildUrl()));
}

function bindAjaxFilters() {
  document.querySelectorAll('[data-ajax-filter]').forEach((form) => {
    const targetSelector = form.dataset.results;
    if (!targetSelector || form.dataset.ajaxBound) return;
    form.dataset.ajaxBound = 'true';
    let request;
    let timer;
    const buildUrl = () => {
      const url = new URL(form.action || window.location.href, window.location.href);
      new FormData(form).forEach((value, key) => {
        if (value) url.searchParams.set(key, value);
        else url.searchParams.delete(key);
      });
      return url;
    };
    const update = (url) => {
      if (request) request.abort();
      request = new AbortController();
      const target = document.querySelector(targetSelector);
      if (!target) return;
      target.setAttribute('aria-busy', 'true');
      target.classList.add('is-updating');
      form.classList.add('is-loading');
      fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, signal: request.signal })
        .then((response) => {
          if (!response.ok) throw new Error(`Filter request failed (${response.status})`);
          return response.text();
        })
        .then((html) => {
          const parsed = new DOMParser().parseFromString(html, 'text/html');
          const replacement = parsed.querySelector(targetSelector);
          if (!replacement) throw new Error('Filtered results were not returned.');
          const summaryValueSelector = form.dataset.summaryValue;
          const summaryNoteSelector = form.dataset.summaryNote;
          const summaryValue = summaryValueSelector ? document.querySelector(summaryValueSelector) : null;
          const summaryNote = summaryNoteSelector ? document.querySelector(summaryNoteSelector) : null;
          const summaryAmount = Number(replacement.dataset.overallSales);
          if (summaryValueSelector && (!summaryValue || !Number.isFinite(summaryAmount))) {
            throw new Error('Filtered sales revenue was not returned.');
          }
          if (summaryNoteSelector && (!summaryNote || replacement.dataset.overallSalesNote === undefined)) {
            throw new Error('Filtered sales date range was not returned.');
          }
          replacement.style.minHeight = `${target.offsetHeight}px`;
          replacement.classList.add('is-entering');
          target.replaceWith(replacement);
          if (summaryValue) {
            summaryValue.textContent = `₱${new Intl.NumberFormat(undefined, {
              minimumFractionDigits: 2,
              maximumFractionDigits: 2,
            }).format(summaryAmount)}`;
          }
          if (summaryNote) summaryNote.textContent = replacement.dataset.overallSalesNote;
          updateTablePagination();
          window.requestAnimationFrame(() => replacement.classList.remove('is-entering'));
          window.history.replaceState({}, '', url.toString());
          bindAjaxFilters();
          if (window.lucide) window.lucide.createIcons();
        })
        .catch((error) => {
          if (error.name !== 'AbortError') console.error(error);
          const currentTarget = document.querySelector(targetSelector);
          if (currentTarget) {
            currentTarget.setAttribute('aria-busy', 'false');
            currentTarget.classList.remove('is-updating');
          }
        })
        .finally(() => {
          form.classList.remove('is-loading');
          const currentTarget = document.querySelector(targetSelector);
          if (currentTarget) currentTarget.setAttribute('aria-busy', 'false');
        });
    };
    form.addEventListener('submit', (event) => {
      event.preventDefault();
      update(buildUrl());
    });
    const search = form.querySelector('input[name="search"]');
    if (search) search.addEventListener('input', () => {
      window.clearTimeout(timer);
      timer = window.setTimeout(() => update(buildUrl()), 300);
    });
    const dateFrom = form.querySelector('input[name="date_from"]');
    const dateTo = form.querySelector('input[name="date_to"]');
    const syncDateBounds = () => {
      if (!dateFrom || !dateTo) return;
      dateTo.min = dateFrom.value;
      dateFrom.max = dateTo.value;
    };
    form.querySelectorAll('input[type="date"]').forEach((dateInput) => {
      dateInput.addEventListener('change', () => {
        syncDateBounds();
        update(buildUrl());
      });
    });
    const resetDateFilters = form.querySelector('[data-reset-date-filters]');
    if (resetDateFilters && dateFrom && dateTo) {
      resetDateFilters.addEventListener('click', () => {
        if (!dateFrom.value && !dateTo.value) return;
        dateFrom.value = '';
        dateTo.value = '';
        syncDateBounds();
        window.clearTimeout(timer);
        update(buildUrl());
      });
    }
    form.addEventListener('filterchange', () => update(buildUrl()));
  });
}

function bindAuditFilter() {
  const form = document.querySelector('[data-audit-filter]');
  const target = document.querySelector('#audit-results');
  if (!form || !target || form.dataset.bound) return;
  form.dataset.bound = 'true';
  const search = form.querySelector('input[name="search"]');
  const roleToggle = document.querySelector('[data-audit-role-toggle]');
  let request;
  let timer;
  const buildUrl = () => {
    const url = new URL(form.action, window.location.href);
    new FormData(form).forEach((value, key) => {
      if (value) url.searchParams.set(key, value);
      else url.searchParams.delete(key);
    });
    return url;
  };
  const syncFilters = (url) => {
    const roleInput = form.querySelector('input[name="role"]');
    const requestedRole = url.searchParams.get('role') || '';
    const role = ['admin', 'staff'].includes(requestedRole) ? requestedRole : '';
    if (roleInput) roleInput.value = role;
    if (search) search.value = url.searchParams.get('search') || '';

    const typeInput = form.querySelector('input[name="type"]');
    const typeSelect = typeInput && typeInput.closest('[data-filter-select]');
    if (typeInput && typeSelect) {
      const options = Array.from(typeSelect.querySelectorAll('[data-filter-option]'));
      const selectedOption = options.find((option) => option.dataset.filterOption === (url.searchParams.get('type') || ''))
        || options.find((option) => option.dataset.filterOption === '');
      typeInput.value = selectedOption ? selectedOption.dataset.filterOption : '';
      options.forEach((option) => {
        option.setAttribute('aria-selected', option === selectedOption ? 'true' : 'false');
      });
      const toggle = typeSelect.querySelector('[data-filter-select-toggle]');
      const label = selectedOption && (selectedOption.dataset.filterLabel || selectedOption.textContent.trim());
      const textNode = toggle && Array.from(toggle.childNodes).find((node) => node.nodeType === Node.TEXT_NODE);
      if (textNode && label) textNode.textContent = label;
    }

    if (roleToggle) {
      roleToggle.classList.toggle('active', role !== '');
      roleToggle.lastChild.textContent = role === 'staff' ? 'Staff only' : (role === 'admin' ? 'Admin only' : 'All users');
    }
  };
  const showError = () => {
    let error = target.querySelector('[data-audit-request-error]');
    if (!error) {
      error = document.createElement('div');
      error.className = 'alert alert-danger';
      error.setAttribute('role', 'alert');
      error.dataset.auditRequestError = '';
      target.prepend(error);
    }
    error.textContent = 'Could not load audit logs. Please try again.';
  };
  const update = (url, historyMode = 'replace') => {
    if (request) request.abort();
    const controller = new AbortController();
    request = controller;
    target.querySelector('[data-audit-request-error]')?.remove();
    target.setAttribute('aria-busy', 'true');
    target.classList.add('is-updating');
    form.classList.add('is-loading');
    fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }, signal: controller.signal })
      .then((response) => {
        if (!response.ok) throw new Error(`Audit filter request failed (${response.status})`);
        return response.text();
      })
      .then((html) => {
        if (request !== controller) return;
        const parsed = new DOMParser().parseFromString(html, 'text/html');
        const replacement = parsed.querySelector('#audit-results-fragment');
        if (!replacement) throw new Error('Filtered audit results were not returned.');
        target.replaceChildren(...replacement.childNodes);
        const deleteForm = target.closest('form[data-audit-delete-form]');
        if (deleteForm) deleteForm.action = url.toString();
        if (historyMode === 'push') window.history.pushState({}, '', url.toString());
        else if (historyMode === 'replace') window.history.replaceState({}, '', url.toString());
        if (window.lucide) window.lucide.createIcons();
        if (historyMode === 'push') target.querySelector('.table-pagination-status')?.focus();
      })
      .catch((error) => {
        if (error.name === 'AbortError' || request !== controller) return;
        console.error(error);
        showError();
      })
      .finally(() => {
        if (request !== controller) return;
        request = null;
        form.classList.remove('is-loading');
        target.setAttribute('aria-busy', 'false');
        target.classList.remove('is-updating');
      });
  };
  const apply = () => {
    window.clearTimeout(timer);
    update(buildUrl());
  };
  if (search) {
    search.addEventListener('input', () => {
      window.clearTimeout(timer);
      timer = window.setTimeout(apply, 300);
    });
  }
  form.addEventListener('filterchange', apply);
  if (roleToggle) {
    roleToggle.addEventListener('click', (event) => {
      event.preventDefault();
      const url = buildUrl();
      const currentRole = url.searchParams.get('role') || '';
      const nextRole = currentRole === '' ? 'staff' : (currentRole === 'staff' ? 'admin' : '');
      url.searchParams.set('role', nextRole);
      form.querySelector('input[name="role"]').value = nextRole;
      update(url);
      roleToggle.classList.toggle('active', nextRole !== '');
      roleToggle.lastChild.textContent = nextRole === 'staff' ? 'Staff only' : (nextRole === 'admin' ? 'Admin only' : 'All users');
    });
  }
  target.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) return;
    const link = event.target.closest('.audit-pagination a[data-audit-page][href]');
    if (
      !link
      || event.defaultPrevented
      || event.button !== 0
      || event.metaKey
      || event.ctrlKey
      || event.shiftKey
      || event.altKey
      || link.hasAttribute('download')
      || (link.target && link.target !== '_self')
    ) return;

    const url = new URL(link.href, window.location.href);
    if (url.origin !== window.location.origin) return;

    event.preventDefault();
    update(url, 'push');
  });
  window.addEventListener('popstate', () => {
    window.clearTimeout(timer);
    const url = new URL(window.location.href);
    syncFilters(url);
    update(url, 'none');
  });
}

function bindPenHistoryPagination() {
  const sectionSelector = '.pen-history-card';
  if (!document.querySelector(sectionSelector)) return;

  let request;
  const loadPage = async (url, addHistoryEntry) => {
    if (request) request.abort();
    const controller = new AbortController();
    request = controller;
    const currentSection = document.querySelector(sectionSelector);
    if (!currentSection) return;

    const tableHeight = currentSection.querySelector('.pen-history-table')?.getBoundingClientRect().height || 0;
    currentSection.setAttribute('aria-busy', 'true');
    const status = currentSection.querySelector('.pen-history-pagination [role="status"]');
    if (status) status.textContent = 'Loading transfer history…';

    try {
      const response = await fetch(url.toString(), {
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        signal: controller.signal
      });
      if (!response.ok) throw new Error(`Transfer history request failed (${response.status}).`);

      const parsed = new DOMParser().parseFromString(await response.text(), 'text/html');
      const replacement = parsed.querySelector(sectionSelector);
      if (!replacement) throw new Error('Transfer history was not returned.');
      if (request !== controller) return;

      const replacementTable = replacement.querySelector('.pen-history-table');
      if (replacementTable && tableHeight > 0) {
        replacementTable.style.minBlockSize = `${Math.ceil(tableHeight)}px`;
      }
      currentSection.replaceWith(replacement);
      if (addHistoryEntry) window.history.pushState({ transferHistoryPage: true }, '', url.toString());
      if (window.lucide) window.lucide.createIcons();
      replacement.querySelector('.pen-history-pagination [role="status"]')?.focus({ preventScroll: true });
    } catch (error) {
      if (error.name === 'AbortError') return;
      console.error('Unable to load transfer history.', error);
      if (request !== controller) return;

      const latestSection = document.querySelector(sectionSelector);
      if (latestSection) {
        latestSection.setAttribute('aria-busy', 'false');
        const latestStatus = latestSection.querySelector('.pen-history-pagination [role="status"]');
        if (latestStatus) latestStatus.textContent = 'Unable to load transfer history. Please try again.';
      }
    } finally {
      if (request === controller) {
        const latestSection = document.querySelector(sectionSelector);
        if (latestSection) latestSection.setAttribute('aria-busy', 'false');
        request = null;
      }
    }
  };

  document.addEventListener('click', (event) => {
    if (!(event.target instanceof Element)) return;
    const link = event.target.closest('.pen-history-pagination a[href]');
    if (
      !link
      || event.defaultPrevented
      || event.button !== 0
      || event.metaKey
      || event.ctrlKey
      || event.shiftKey
      || event.altKey
      || link.hasAttribute('download')
      || (link.target && link.target !== '_self')
    ) return;

    const url = new URL(link.href, window.location.href);
    if (url.origin !== window.location.origin) return;

    event.preventDefault();
    loadPage(url, true);
  });

  window.addEventListener('popstate', () => {
    if (document.querySelector(sectionSelector)) {
      loadPage(new URL(window.location.href), false);
    }
  });
}

bindFilterSelects();
bindPigFilter();
bindAjaxFilters();
bindAuditFilter();
bindPenHistoryPagination();

document.querySelectorAll('button, .btn, .icon-button, .sidebar-nav a, .mobile-nav-link').forEach((element) => {
  element.addEventListener('pointerdown', () => element.classList.add('is-pressed'));
  element.addEventListener('pointerup', () => element.classList.remove('is-pressed'));
  element.addEventListener('pointerleave', () => element.classList.remove('is-pressed'));
});

const systemNotice = document.querySelector('[data-system-notice]');
if (systemNotice) {
  const noticeViewport = systemNotice.querySelector('.system-notice-viewport');
  const noticeTrack = systemNotice.querySelector('.system-notice-track');
  const noticeMessage = systemNotice.querySelector('[data-system-notice-message]');
  const motionPreference = window.matchMedia('(prefers-reduced-motion: no-preference)');
  let offlineAfterSeconds = Number(systemNotice.dataset.offlineAfterSeconds);
  const canPair = systemNotice.dataset.canPair === 'true';
  let paired = systemNotice.dataset.paired === 'true';
  let readingMatches = systemNotice.dataset.readingMatches === 'true';
  let ageSeconds = systemNotice.dataset.ageSeconds === '' ? null : Number(systemNotice.dataset.ageSeconds);
  let lastSeen = systemNotice.dataset.lastSeen || null;
  let highReadingsCount = Number(systemNotice.dataset.highReadingCount);
  let statusUnavailable = false;
  let statusRequestInProgress = false;
  let statusTimer = null;
  let lastAgeUpdate = Date.now();
  let renderedMessage = '';
  let resizeTimer = null;

  const setMotion = (isMoving) => {
    systemNotice.dataset.moving = String(isMoving);
  };

  const updateTicker = (message) => {
    const item = document.createElement('span');
    item.className = 'system-notice-copy';
    item.textContent = message;
    noticeTrack.replaceChildren(item);
    const itemWidth = item.getBoundingClientRect().width;
    if (itemWidth <= 0) return;
    const copies = Math.max(2, Math.ceil(noticeViewport.clientWidth / itemWidth) + 1);
    for (let index = 1; index < copies; index += 1) {
      noticeTrack.append(item.cloneNode(true));
    }
    noticeTrack.style.setProperty('--system-notice-distance', `${-itemWidth}px`);
    noticeTrack.style.setProperty('--system-notice-duration', `${Math.max(18, itemWidth / 24)}s`);
    noticeTrack.style.animation = 'none';
    void noticeTrack.offsetHeight;
    noticeTrack.style.removeProperty('animation');
  };

  const deviceIsOnline = () => paired
    && readingMatches
    && ageSeconds !== null
    && ageSeconds >= 0
    && ageSeconds <= offlineAfterSeconds;

  const getMessage = () => {
    if (statusUnavailable) return 'Sensor status is unavailable. Please check the Monitoring page.';
    let message;
    if (!paired) {
      message = canPair
        ? 'Sensor device is not paired. Please pair it in Settings.'
        : 'Sensor device is not paired. Please ask an administrator to pair it in Settings.';
    } else if (!deviceIsOnline()) {
      message = lastSeen
        ? `Sensor device is offline. Last report: ${lastSeen}.`
        : 'Sensor device is offline. No report has been received.';
    } else if (highReadingsCount > 0) {
      return `High readings detected: ${highReadingsCount} in the latest 50 sensor readings.`;
    } else {
      return 'System safe: device online and no high readings in the latest 50 sensor readings.';
    }
    if (highReadingsCount > 0) {
      message += ` ${highReadingsCount} high readings detected in the latest 50 sensor readings.`;
    }
    return message;
  };

  const renderNotice = () => {
    const isAlert = statusUnavailable || !paired || !deviceIsOnline() || highReadingsCount > 0;
    systemNotice.classList.toggle('system-notice--alert', isAlert);
    systemNotice.classList.toggle('system-notice--safe', !isAlert);
    const message = getMessage();
    if (message === renderedMessage) return;
    renderedMessage = message;
    if (noticeMessage.textContent !== message) noticeMessage.textContent = message;
    updateTicker(message);
  };

  const updateStatus = (data) => {
    const nextAge = data.device_age_seconds;
    if (
      typeof data.device_paired !== 'boolean'
      || typeof data.device_reading_matches !== 'boolean'
      || !Number.isInteger(data.high_readings_count)
      || data.high_readings_count < 0
      || !Number.isInteger(data.device_offline_after_seconds)
      || data.device_offline_after_seconds < 1
      || (nextAge !== null && !Number.isFinite(Number(nextAge)))
      || (data.device_last_seen !== null && typeof data.device_last_seen !== 'string')
    ) {
      throw new Error('Sensor status response has an invalid shape.');
    }
    paired = data.device_paired;
    readingMatches = data.device_reading_matches;
    ageSeconds = nextAge === null ? null : Number(nextAge);
    lastSeen = data.device_last_seen;
    highReadingsCount = data.high_readings_count;
    offlineAfterSeconds = data.device_offline_after_seconds;
    lastAgeUpdate = Date.now();
    statusUnavailable = false;
    renderNotice();
  };

  const markStatusUnavailable = (error) => {
    console.error('Unable to refresh the system notice:', error);
    statusUnavailable = true;
    renderNotice();
  };

  const pollSystemNotice = async () => {
    if (document.hidden || statusRequestInProgress) return;
    statusRequestInProgress = true;
    try {
      const response = await fetch(systemNotice.dataset.endpoint, {
        cache: 'no-store',
        headers: { Accept: 'application/json' }
      });
      if (!response.ok) throw new Error(`Sensor status request failed (${response.status})`);
      updateStatus(await response.json());
    } catch (error) {
      markStatusUnavailable(error);
    } finally {
      statusRequestInProgress = false;
      if (!document.hidden) statusTimer = window.setTimeout(pollSystemNotice, 15000);
    }
  };

  systemNotice.classList.add('is-enhanced');
  setMotion(motionPreference.matches);
  renderNotice();
  motionPreference.addEventListener?.('change', (event) => setMotion(event.matches));
  document.addEventListener('visibilitychange', () => {
    if (document.hidden && statusTimer !== null) {
      window.clearTimeout(statusTimer);
      statusTimer = null;
    } else if (!document.hidden && statusTimer === null) {
      pollSystemNotice();
    }
  });
  statusTimer = window.setTimeout(pollSystemNotice, 15000);
  window.addEventListener('resize', () => {
    window.clearTimeout(resizeTimer);
    resizeTimer = window.setTimeout(() => updateTicker(renderedMessage), 120);
  }, { passive: true });
  window.setInterval(() => {
    if (document.hidden) {
      lastAgeUpdate = Date.now();
      return;
    }
    if (ageSeconds !== null) {
      const now = Date.now();
      const elapsedSeconds = Math.floor((now - lastAgeUpdate) / 1000);
      if (elapsedSeconds > 0) {
        ageSeconds += elapsedSeconds;
        lastAgeUpdate += elapsedSeconds * 1000;
        renderNotice();
      }
    }
  }, 1000);
}

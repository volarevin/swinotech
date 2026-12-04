ALTER TABLE `pigs`
  MODIFY `category` ENUM('boar', 'fattener', 'sow', 'piglet') COLLATE utf8mb4_unicode_ci NOT NULL;
  
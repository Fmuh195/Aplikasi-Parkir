USE parkir;

ALTER TABLE `user` MODIFY `role` ENUM('admin','user','kasir') NOT NULL DEFAULT 'user';

ALTER TABLE `parkir` 
  ADD COLUMN `kasir_id` INT NULL AFTER `user_id`,
  ADD COLUMN `kasir_nama` VARCHAR(50) NULL AFTER `kasir_id`,
  ADD COLUMN `waktu_transaksi` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP AFTER `kasir_nama`;

ALTER TABLE `parkir` ADD INDEX `idx_kasir_id` (`kasir_id`);
ALTER TABLE `parkir` ADD INDEX `idx_waktu_transaksi` (`waktu_transaksi`);
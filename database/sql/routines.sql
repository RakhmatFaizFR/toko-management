-- SQL routines for database db_toko_pbd
-- Run this script only when these routines do not already exist, or after backing up
-- the current routines. It recreates the Function, Stored Procedure, and Triggers.

USE db_toko_pbd;

DROP TRIGGER IF EXISTS trg_stok_penerimaan;
DROP TRIGGER IF EXISTS trg_stok_penjualan;
DROP TRIGGER IF EXISTS trg_stok_penjualan_sesudah;
DROP PROCEDURE IF EXISTS sp_hitung_total_penjualan;
DROP FUNCTION IF EXISTS fn_harga_jual;

DELIMITER //

CREATE FUNCTION fn_harga_jual(p_idbarang INT)
RETURNS DECIMAL(15,2)
READS SQL DATA
BEGIN
    DECLARE v_harga_dasar DECIMAL(15,2);
    DECLARE v_margin DECIMAL(8,2);

    SELECT MAX(harga)
    INTO v_harga_dasar
    FROM barang
    WHERE idbarang = p_idbarang
      AND status = 1;

    SELECT MAX(persen)
    INTO v_margin
    FROM margin_penjualan
    WHERE status = 1;

    IF v_harga_dasar IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Barang tidak ditemukan atau tidak aktif';
    END IF;

    IF v_margin IS NULL THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Margin aktif belum tersedia';
    END IF;

    RETURN ROUND(v_harga_dasar * (1 + v_margin / 100), 2);
END //

CREATE PROCEDURE sp_hitung_total_penjualan(
    IN p_idpenjualan INT,
    IN p_persen_ppn DECIMAL(5,2)
)
BEGIN
    DECLARE v_subtotal DECIMAL(15,2);

    IF p_persen_ppn IS NULL OR p_persen_ppn < 0 OR p_persen_ppn > 100 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Persentase PPN tidak valid';
    END IF;

    IF NOT EXISTS (
        SELECT 1 FROM penjualan WHERE idpenjualan = p_idpenjualan
    ) THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Transaksi penjualan tidak ditemukan';
    END IF;

    SELECT COALESCE(SUM(subtotal), 0)
    INTO v_subtotal
    FROM detail_penjualan
    WHERE penjualan_idpenjualan = p_idpenjualan;

    UPDATE penjualan
    SET subtotal_nilai = v_subtotal,
        ppn = ROUND(v_subtotal * p_persen_ppn / 100),
        total_nilai = v_subtotal + ROUND(v_subtotal * p_persen_ppn / 100)
    WHERE idpenjualan = p_idpenjualan;
END //

CREATE TRIGGER trg_stok_penerimaan
AFTER INSERT ON detail_penerimaan
FOR EACH ROW
BEGIN
    DECLARE v_stok_sekarang INT DEFAULT 0;

    SELECT COALESCE(SUM(masuk - keluar), 0)
    INTO v_stok_sekarang
    FROM kartu_stok
    WHERE idbarang = NEW.barang_idbarang;

    INSERT INTO kartu_stok (
        jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang
    )
    VALUES (
        'P', NEW.jumlah_terima, 0,
        v_stok_sekarang + NEW.jumlah_terima,
        NEW.idpenerimaan, NEW.barang_idbarang
    );
END //

CREATE TRIGGER trg_stok_penjualan
BEFORE INSERT ON detail_penjualan
FOR EACH ROW
BEGIN
    DECLARE v_stok_sekarang INT DEFAULT 0;

    SELECT COALESCE(SUM(masuk - keluar), 0)
    INTO v_stok_sekarang
    FROM kartu_stok
    WHERE idbarang = NEW.idbarang;

    IF NEW.jumlah <= 0 THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Jumlah penjualan harus lebih dari 0';
    END IF;

    IF v_stok_sekarang < NEW.jumlah THEN
        SIGNAL SQLSTATE '45000'
        SET MESSAGE_TEXT = 'Stok barang tidak mencukupi';
    END IF;
END //

CREATE TRIGGER trg_stok_penjualan_sesudah
AFTER INSERT ON detail_penjualan
FOR EACH ROW
BEGIN
    DECLARE v_stok_sekarang INT DEFAULT 0;

    SELECT COALESCE(SUM(masuk - keluar), 0)
    INTO v_stok_sekarang
    FROM kartu_stok
    WHERE idbarang = NEW.idbarang;

    INSERT INTO kartu_stok (
        jenis_transaksi, masuk, keluar, stock, idtransaksi, idbarang
    )
    VALUES (
        'J', 0, NEW.jumlah,
        v_stok_sekarang - NEW.jumlah,
        NEW.penjualan_idpenjualan, NEW.idbarang
    );
END //

DELIMITER ;

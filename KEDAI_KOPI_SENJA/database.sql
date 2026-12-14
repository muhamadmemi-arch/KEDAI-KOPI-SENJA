-- Import file ini setelah memilih database Kedai Kopi Senja di phpMyAdmin.
-- Jangan jalankan berulang kali pada database yang sudah berisi data.

CREATE TABLE IF NOT EXISTS menu (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_menu VARCHAR(100) NOT NULL,
    gambar VARCHAR(255) NULL,
    kategori ENUM('Kopi','Non-Kopi','Makanan') NOT NULL,
    harga INT NOT NULL,
    stok INT NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NULL,
    kode_transaksi VARCHAR(20) NOT NULL UNIQUE,
    nama_pelanggan VARCHAR(100) NOT NULL,
    total_bayar INT NOT NULL,
    diskon INT NOT NULL DEFAULT 0,
    payment_method VARCHAR(20) NOT NULL DEFAULT 'Tunai',
    tanggal_transaksi DATETIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS detail_transaksi (
    id INT AUTO_INCREMENT PRIMARY KEY,
    transaksi_id INT NOT NULL,
    menu_id INT NOT NULL,
    harga_satuan INT NOT NULL,
    jumlah INT NOT NULL,
    subtotal INT NOT NULL,
    CONSTRAINT fk_detail_transaksi FOREIGN KEY (transaksi_id)
        REFERENCES transaksi(id) ON DELETE CASCADE,
    CONSTRAINT fk_detail_menu FOREIGN KEY (menu_id)
        REFERENCES menu(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('owner','admin','kasir') NOT NULL,
    aktif TINYINT(1) NOT NULL DEFAULT 1,
    dibuat_pada DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) VALUES
('Kopi Senja','assets/menu/kopi_senja.jpg','Kopi',18000,30),
('Americano','assets/menu/americano.jpg','Kopi',15000,25),
('Cappuccino','assets/menu/cappuccino.jpg','Kopi',22000,20),
('Matcha Latte','assets/menu/matcha_latte.jpg','Non-Kopi',23000,15),
('Cokelat','assets/menu/chocolate.jpg','Non-Kopi',20000,20),
('Roti Bakar','assets/menu/grilled_cheese.jpg','Makanan',16000,18),
('Espresso','assets/menu/espresso.jpg','Kopi',14000,20),
('Croissant','assets/menu/croissant.jpg','Makanan',18000,12),
('Cinnamon Roll','assets/menu/cinnamon_roll.jpg','Makanan',19000,12),
('Kopi Susu Gula Aren','assets/menu/kopi_susu_gula_aren.jpg','Kopi',21000,24),
('Cafe Latte','assets/menu/cafe_latte.jpg','Kopi',22000,20),
('Vanilla Latte','assets/menu/cafe_latte.jpg','Kopi',24000,18),
('Caramel Macchiato','assets/menu/caramel_macchiato.jpg','Kopi',26000,16),
('Cold Brew','assets/menu/cold_brew.jpg','Kopi',23000,15),
('Mocha','assets/menu/cokelat_mocha.jpg','Kopi',25000,16),
('Strawberry Milk','assets/menu/chocolate.jpg','Non-Kopi',22000,18),
('Lemon Tea','assets/menu/lemon_tea.jpg','Non-Kopi',15000,24),
('Chocolate','assets/menu/chocolate.jpg','Non-Kopi',20000,20),
('Grilled Cheese','assets/menu/grilled_cheese.jpg','Makanan',24000,12),
('Brownies','assets/menu/brownies.jpg','Makanan',17000,15);
-- Koleksi tambahan V16
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) VALUES
('Flat White','assets/menu/cafe_latte.jpg','Kopi',24000,18),
('Piccolo Latte','assets/menu/cappuccino.jpg','Kopi',22000,15),
('Spanish Latte','assets/menu/cafe_latte.jpg','Kopi',26000,18),
('Hazelnut Latte','assets/menu/cafe_latte.jpg','Kopi',26000,16),
('Butterscotch Latte','assets/menu/caramel_macchiato.jpg','Kopi',27000,16),
('Oat Milk Latte','assets/menu/cafe_latte.jpg','Kopi',28000,14),
('Kopi Pandan','assets/menu/kopi_susu_gula_aren.jpg','Kopi',25000,18),
('Kopi Klepon','assets/menu/kopi_susu_gula_aren.jpg','Kopi',26000,16),
('Kopi Kelapa','assets/menu/cold_brew.jpg','Kopi',25000,16),
('Affogato','assets/menu/espresso.jpg','Kopi',24000,12),
('Dirty Matcha','assets/menu/matcha_latte.jpg','Non-Kopi',28000,14),
('Hojicha Latte','assets/menu/matcha_latte.jpg','Non-Kopi',27000,14),
('Taro Milk','assets/menu/chocolate.jpg','Non-Kopi',23000,16),
('Red Velvet Latte','assets/menu/chocolate.jpg','Non-Kopi',25000,14),
('抹茶 Strawberry','assets/menu/matcha_latte.jpg','Non-Kopi',28000,12),
('Lychee Tea','assets/menu/lemon_tea.jpg','Non-Kopi',19000,20),
('Peach Tea','assets/menu/lemon_tea.jpg','Non-Kopi',19000,20),
('Passion Fruit Tea','assets/menu/lemon_tea.jpg','Non-Kopi',21000,18),
('Yuzu Honey','assets/menu/lemon_tea.jpg','Non-Kopi',22000,18),
('Mango Yakult','assets/menu/chocolate.jpg','Non-Kopi',24000,16),
('Blue Ocean Soda','assets/menu/lemon_tea.jpg','Non-Kopi',22000,16),
('Strawberry Mojito','assets/menu/chocolate.jpg','Non-Kopi',24000,16),
('French Fries','assets/menu/grilled_cheese.jpg','Makanan',18000,20),
('Chicken Popcorn','assets/menu/grilled_cheese.jpg','Makanan',26000,15),
('Chicken Sandwich','assets/menu/grilled_cheese.jpg','Makanan',29000,12),
('Beef Burger','assets/menu/grilled_cheese.jpg','Makanan',35000,12),
('Tuna Sandwich','assets/menu/grilled_cheese.jpg','Makanan',30000,10),
('Waffle Classic','assets/menu/croissant.jpg','Makanan',25000,14),
('Pancake Maple','assets/menu/cinnamon_roll.jpg','Makanan',27000,12),
('Banana Bread','assets/menu/brownies.jpg','Makanan',19000,12),
('Cheesecake','assets/menu/brownies.jpg','Makanan',28000,10),
('Tiramisu','assets/menu/brownies.jpg','Makanan',29000,10),
('Cookies Choco Chip','assets/menu/brownies.jpg','Makanan',15000,20),
('Donut Glaze','assets/menu/cinnamon_roll.jpg','Makanan',14000,20),
('Garlic Bread','assets/menu/grilled_cheese.jpg','Makanan',17000,16),
('Mac & Cheese','assets/menu/grilled_cheese.jpg','Makanan',30000,10);

-- Koleksi tambahan V17: makanan berat dan camilan
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) VALUES
('Kentang Goreng Original','assets/menu/grilled_cheese.jpg','Makanan',18000,25),
('Kentang Goreng Keju','assets/menu/grilled_cheese.jpg','Makanan',22000,20),
('Kentang Goreng BBQ','assets/menu/grilled_cheese.jpg','Makanan',22000,20),
('Mie Rebus Original','assets/menu/grilled_cheese.jpg','Makanan',16000,20),
('Mie Rebus Telur','assets/menu/grilled_cheese.jpg','Makanan',20000,20),
('Mie Goreng Original','assets/menu/grilled_cheese.jpg','Makanan',17000,20),
('Mie Goreng Spesial','assets/menu/grilled_cheese.jpg','Makanan',23000,18),
('Nasi Goreng Senja','assets/menu/grilled_cheese.jpg','Makanan',25000,18),
('Sosis Bakar','assets/menu/grilled_cheese.jpg','Makanan',18000,20),
('Nugget Ayam','assets/menu/grilled_cheese.jpg','Makanan',19000,20),
('Pisang Goreng','assets/menu/cinnamon_roll.jpg','Makanan',16000,20),
('Pisang Cokelat','assets/menu/brownies.jpg','Makanan',19000,18),
('Roti Maryam Cokelat','assets/menu/grilled_cheese.jpg','Makanan',18000,18),
('Toast Telur Keju','assets/menu/grilled_cheese.jpg','Makanan',24000,15),
('Chicken Katsu Rice','assets/menu/grilled_cheese.jpg','Makanan',29000,12),
('Onion Rings','assets/menu/grilled_cheese.jpg','Makanan',19000,18),
('Mix Platter','assets/menu/grilled_cheese.jpg','Makanan',32000,12),
('Singkong Goreng','assets/menu/grilled_cheese.jpg','Makanan',16000,20);

-- Katalog tambahan V19
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Kentang Goreng Original','assets/menu/kentang_goreng_real.jpg','Makanan',18000,25
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kentang Goreng Original');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Kentang Goreng Keju','assets/menu/kentang_goreng_real.jpg','Makanan',22000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kentang Goreng Keju');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Kentang Goreng BBQ','assets/menu/kentang_goreng_real.jpg','Makanan',22000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kentang Goreng BBQ');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Kentang Wedges','assets/menu/kentang_goreng_real.jpg','Makanan',21000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kentang Wedges');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Rebus Original','assets/menu/indomie_kuah_susu_real.jpg','Makanan',16000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Rebus Original');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Rebus Telur','assets/menu/indomie_kuah_susu_real.jpg','Makanan',20000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Rebus Telur');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Rebus Seafood','assets/menu/indomie_kuah_susu_real.jpg','Makanan',26000,15
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Rebus Seafood');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Goreng Original','assets/menu/indomie_kuah_susu_real.jpg','Makanan',17000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Goreng Original');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Goreng Spesial','assets/menu/indomie_kuah_susu_real.jpg','Makanan',23000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Goreng Spesial');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Nyemek Spesial','assets/menu/indomie_kuah_susu_real.jpg','Makanan',23000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Nyemek Spesial');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Nasi Goreng Senja','assets/menu/chicken_katsu_rice_real.jpg','Makanan',25000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Nasi Goreng Senja');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Nasi Goreng Telur','assets/menu/chicken_katsu_rice_real.jpg','Makanan',22000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Nasi Goreng Telur');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Nasi Goreng Ayam','assets/menu/chicken_katsu_rice_real.jpg','Makanan',28000,15
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Nasi Goreng Ayam');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Es Jeruk Peras','assets/menu/es_jeruk_real.jpg','Non-Kopi',15000,25
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Es Jeruk Peras');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Es Jeruk Nipis','assets/menu/es_jeruk_real.jpg','Non-Kopi',13000,25
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Es Jeruk Nipis');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Es Teh Manis','assets/menu/es_teh_real.jpg','Non-Kopi',8000,30
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Es Teh Manis');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Es Teh Lemon','assets/menu/lemon_tea.jpg','Non-Kopi',16000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Es Teh Lemon');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Sosis Bakar','assets/menu/brownies.jpg','Makanan',18000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Sosis Bakar');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Nugget Ayam','assets/menu/brownies.jpg','Makanan',19000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Nugget Ayam');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Pisang Goreng','assets/menu/brownies.jpg','Makanan',16000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Pisang Goreng');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Pisang Cokelat','assets/menu/brownies.jpg','Makanan',19000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Pisang Cokelat');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Dimsum Ayam','assets/menu/brownies.jpg','Makanan',22000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Dimsum Ayam');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Cireng Bumbu Rujak','assets/menu/brownies.jpg','Makanan',16000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Cireng Bumbu Rujak');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Chicken Wings BBQ','assets/menu/brownies.jpg','Makanan',28000,15
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Chicken Wings BBQ');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Roti Bakar Cokelat Keju','assets/menu/grilled_cheese.jpg','Makanan',20000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Roti Bakar Cokelat Keju');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Chicken Katsu Rice','assets/menu/chicken_katsu_rice_real.jpg','Makanan',29000,12
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Chicken Katsu Rice');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Telur Setengah Matang','assets/menu/brownies.jpg','Makanan',12000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Telur Setengah Matang');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Indomie Kuah Susu','assets/menu/indomie_kuah_susu_real.jpg','Makanan',22000,15
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Indomie Kuah Susu');

UPDATE menu SET gambar='assets/menu/kentang_goreng_real.jpg' WHERE nama_menu LIKE 'Kentang%';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg' WHERE nama_menu LIKE 'Mie Rebus%' OR nama_menu LIKE 'Mie Kuah%' OR nama_menu='Indomie Kuah Susu';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg' WHERE nama_menu LIKE 'Mie Goreng%' OR nama_menu LIKE 'Mie Nyemek%';
UPDATE menu SET gambar='assets/menu/chicken_katsu_rice_real.jpg' WHERE nama_menu LIKE 'Nasi Goreng%' OR nama_menu='Chicken Katsu Rice';
UPDATE menu SET gambar='assets/menu/es_jeruk_real.jpg' WHERE nama_menu LIKE 'Es Jeruk%';
UPDATE menu SET gambar='assets/menu/es_teh_real.jpg' WHERE nama_menu='Es Teh Manis';


-- Koreksi foto katalog sesuai nama masing-masing menu
-- Perbaikan gambar menu Kedai Kopi Senja
UPDATE menu SET gambar='assets/menu/kentang_goreng_real.jpg' WHERE nama_menu LIKE 'Kentang%';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg' WHERE nama_menu LIKE 'Mie Rebus%';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg' WHERE nama_menu LIKE 'Mie Goreng%' OR nama_menu LIKE 'Mie Nyemek%';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg' WHERE nama_menu LIKE 'Indomie Kuah%';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg' WHERE nama_menu LIKE 'Nasi Goreng%';
UPDATE menu SET gambar='assets/menu/es_jeruk_real.jpg' WHERE nama_menu LIKE 'Es Jeruk%';
UPDATE menu SET gambar='assets/menu/es_teh_real.jpg' WHERE nama_menu LIKE 'Es Teh%';
UPDATE menu SET gambar='assets/menu/brownies.jpg' WHERE nama_menu LIKE 'Sosis Bakar%';
UPDATE menu SET gambar='assets/menu/brownies.jpg' WHERE nama_menu LIKE 'Nugget%';
UPDATE menu SET gambar='assets/menu/brownies.jpg' WHERE nama_menu LIKE 'Pisang Goreng%';
UPDATE menu SET gambar='assets/menu/brownies.jpg' WHERE nama_menu LIKE 'Pisang Cokelat%';
UPDATE menu SET gambar='assets/menu/dimsum_real.jpg' WHERE nama_menu LIKE 'Dimsum%';
UPDATE menu SET gambar='assets/menu/cireng_real.jpg' WHERE nama_menu LIKE 'Cireng%';
UPDATE menu SET gambar='assets/menu/chicken_wings_real.jpg' WHERE nama_menu LIKE 'Chicken Wings%';
UPDATE menu SET gambar='assets/menu/grilled_cheese.jpg' WHERE nama_menu LIKE 'Roti Bakar Cokelat%';
UPDATE menu SET gambar='assets/menu/chicken_katsu_rice_real.jpg' WHERE nama_menu LIKE 'Chicken Katsu%';

-- =====================================================
-- PEMBARUAN KATALOG TERPADU KEDAI KOPI SENJA
-- Semua pembaruan versi digabung dalam satu file SQL.
-- =====================================================

-- Sumber pembaruan: upgrade_katalog_v6.sql
UPDATE menu SET gambar='assets/menu/kopi_susu_gula_aren.jpg' WHERE nama_menu='Kopi Senja';
UPDATE menu SET gambar='assets/menu/kopi_susu_gula_aren.jpg' WHERE nama_menu='Kopi Susu Gula Aren';
UPDATE menu SET gambar='assets/menu/americano.jpg' WHERE nama_menu='Americano';
UPDATE menu SET gambar='assets/menu/cappuccino.jpg' WHERE nama_menu='Cappuccino';
UPDATE menu SET gambar='assets/menu/matcha_latte.jpg' WHERE nama_menu='Matcha Latte';
UPDATE menu SET gambar='assets/menu/chocolate.jpg' WHERE nama_menu='Cokelat';
UPDATE menu SET gambar='assets/menu/chocolate.jpg' WHERE nama_menu='Chocolate';
UPDATE menu SET gambar='assets/menu/chocolate.jpg' WHERE nama_menu='Mocha';
UPDATE menu SET gambar='assets/menu/grilled_cheese.jpg' WHERE nama_menu='Roti Bakar';
UPDATE menu SET gambar='assets/menu/espresso.jpg' WHERE nama_menu='Espresso';
UPDATE menu SET gambar='assets/menu/croissant.jpg' WHERE nama_menu='Croissant';
UPDATE menu SET gambar='assets/menu/cinnamon_roll.jpg' WHERE nama_menu='Cinnamon Roll';

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Kopi Susu Gula Aren','assets/menu/kopi_susu_gula_aren.jpg','Kopi',20000,30 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kopi Susu Gula Aren');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Vanilla Latte','assets/menu/cafe_latte.jpg','Kopi',24000,20 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Vanilla Latte');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Cappuccino','assets/menu/cappuccino.jpg','Kopi',23000,20 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Cappuccino');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Americano','assets/menu/americano.jpg','Kopi',18000,25 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Americano');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Caramel Macchiato','assets/menu/caramel_macchiato.jpg','Kopi',26000,18 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Caramel Macchiato');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Cafe Latte','assets/menu/cafe_latte.jpg','Kopi',23000,20 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Cafe Latte');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Espresso','assets/menu/espresso.jpg','Kopi',15000,20 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Espresso');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Cold Brew','assets/menu/cold_brew.jpg','Kopi',22000,18 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Cold Brew');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Matcha Latte','assets/menu/matcha_latte.jpg','Non-Kopi',25000,18 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Matcha Latte');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Signature Chocolate','assets/menu/chocolate.jpg','Non-Kopi',23000,20 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Signature Chocolate');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Strawberry Milk','assets/menu/chocolate.jpg','Non-Kopi',22000,18 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Strawberry Milk');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Iced Lemon Tea','assets/menu/lemon_tea.jpg','Non-Kopi',16000,25 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Iced Lemon Tea');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Butter Croissant','assets/menu/croissant.jpg','Makanan',19000,15 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Butter Croissant');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Cinnamon Roll','assets/menu/cinnamon_roll.jpg','Makanan',22000,12 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Cinnamon Roll');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Grilled Cheese Sandwich','assets/menu/grilled_cheese.jpg','Makanan',26000,12 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Grilled Cheese Sandwich');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Fudgy Brownies','assets/menu/brownies.jpg','Makanan',18000,15 WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Fudgy Brownies');

-- Sumber pembaruan: tambah_menu_koleksi_v14.sql
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Kopi Susu Gula Aren','assets/menu/kopi_susu_gula_aren.jpg','Kopi',21000,24
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE LOWER(nama_menu)='kopi susu gula aren');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Cafe Latte','assets/menu/cafe_latte.jpg','Kopi',22000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE LOWER(nama_menu)='cafe latte');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Vanilla Latte','assets/menu/cafe_latte.jpg','Kopi',24000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE LOWER(nama_menu)='vanilla latte');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Caramel Macchiato','assets/menu/caramel_macchiato.jpg','Kopi',26000,16
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE LOWER(nama_menu)='caramel macchiato');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Cold Brew','assets/menu/cold_brew.jpg','Kopi',23000,15
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE LOWER(nama_menu)='cold brew');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mocha','assets/menu/cokelat_mocha.jpg','Kopi',25000,16
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE LOWER(nama_menu)='mocha');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Strawberry Milk','assets/menu/chocolate.jpg','Non-Kopi',22000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE LOWER(nama_menu)='strawberry milk');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Lemon Tea','assets/menu/lemon_tea.jpg','Non-Kopi',15000,24
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE LOWER(nama_menu)='lemon tea');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Chocolate','assets/menu/chocolate.jpg','Non-Kopi',20000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE LOWER(nama_menu)='chocolate');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Grilled Cheese','assets/menu/grilled_cheese.jpg','Makanan',24000,12
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE LOWER(nama_menu)='grilled cheese');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Brownies','assets/menu/brownies.jpg','Makanan',17000,15
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE LOWER(nama_menu)='brownies');

UPDATE menu SET gambar='assets/menu/chocolate.jpg' WHERE LOWER(nama_menu) IN ('cokelat','chocolate');

-- Sumber pembaruan: tambah_menu_koleksi_v16.sql
-- V16: tambahan katalog 36 produk. Aman dijalankan ulang; tidak menghapus data lama.
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Flat White','assets/menu/cafe_latte.jpg','Kopi',24000,18 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Flat White');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Piccolo Latte','assets/menu/cappuccino.jpg','Kopi',22000,15 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Piccolo Latte');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Spanish Latte','assets/menu/cafe_latte.jpg','Kopi',26000,18 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Spanish Latte');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Hazelnut Latte','assets/menu/cafe_latte.jpg','Kopi',26000,16 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Hazelnut Latte');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Butterscotch Latte','assets/menu/caramel_macchiato.jpg','Kopi',27000,16 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Butterscotch Latte');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Oat Milk Latte','assets/menu/cafe_latte.jpg','Kopi',28000,14 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Oat Milk Latte');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Kopi Pandan','assets/menu/kopi_susu_gula_aren.jpg','Kopi',25000,18 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kopi Pandan');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Kopi Klepon','assets/menu/kopi_susu_gula_aren.jpg','Kopi',26000,16 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kopi Klepon');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Kopi Kelapa','assets/menu/cold_brew.jpg','Kopi',25000,16 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kopi Kelapa');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Affogato','assets/menu/espresso.jpg','Kopi',24000,12 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Affogato');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Dirty Matcha','assets/menu/matcha_latte.jpg','Non-Kopi',28000,14 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Dirty Matcha');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Hojicha Latte','assets/menu/matcha_latte.jpg','Non-Kopi',27000,14 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Hojicha Latte');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Taro Milk','assets/menu/chocolate.jpg','Non-Kopi',23000,16 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Taro Milk');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Red Velvet Latte','assets/menu/chocolate.jpg','Non-Kopi',25000,14 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Red Velvet Latte');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT '抹茶 Strawberry','assets/menu/matcha_latte.jpg','Non-Kopi',28000,12 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='抹茶 Strawberry');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Lychee Tea','assets/menu/lemon_tea.jpg','Non-Kopi',19000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Lychee Tea');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Peach Tea','assets/menu/lemon_tea.jpg','Non-Kopi',19000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Peach Tea');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Passion Fruit Tea','assets/menu/lemon_tea.jpg','Non-Kopi',21000,18 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Passion Fruit Tea');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Yuzu Honey','assets/menu/lemon_tea.jpg','Non-Kopi',22000,18 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Yuzu Honey');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Mango Yakult','assets/menu/chocolate.jpg','Non-Kopi',24000,16 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mango Yakult');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Blue Ocean Soda','assets/menu/lemon_tea.jpg','Non-Kopi',22000,16 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Blue Ocean Soda');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Strawberry Mojito','assets/menu/chocolate.jpg','Non-Kopi',24000,16 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Strawberry Mojito');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'French Fries','assets/menu/grilled_cheese.jpg','Makanan',18000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='French Fries');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Chicken Popcorn','assets/menu/grilled_cheese.jpg','Makanan',26000,15 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Chicken Popcorn');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Chicken Sandwich','assets/menu/grilled_cheese.jpg','Makanan',29000,12 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Chicken Sandwich');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Beef Burger','assets/menu/grilled_cheese.jpg','Makanan',35000,12 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Beef Burger');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Tuna Sandwich','assets/menu/grilled_cheese.jpg','Makanan',30000,10 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Tuna Sandwich');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Waffle Classic','assets/menu/croissant.jpg','Makanan',25000,14 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Waffle Classic');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Pancake Maple','assets/menu/cinnamon_roll.jpg','Makanan',27000,12 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Pancake Maple');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Banana Bread','assets/menu/brownies.jpg','Makanan',19000,12 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Banana Bread');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Cheesecake','assets/menu/brownies.jpg','Makanan',28000,10 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Cheesecake');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Tiramisu','assets/menu/brownies.jpg','Makanan',29000,10 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Tiramisu');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Cookies Choco Chip','assets/menu/brownies.jpg','Makanan',15000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Cookies Choco Chip');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Donut Glaze','assets/menu/cinnamon_roll.jpg','Makanan',14000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Donut Glaze');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Garlic Bread','assets/menu/grilled_cheese.jpg','Makanan',17000,16 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Garlic Bread');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Mac & Cheese','assets/menu/grilled_cheese.jpg','Makanan',30000,10 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mac & Cheese');

-- Sumber pembaruan: tambah_menu_koleksi_v17.sql
-- V17: tambahan menu makanan dan camilan. Aman dijalankan ulang.
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Kentang Goreng Original','assets/menu/grilled_cheese.jpg','Makanan',18000,25 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kentang Goreng Original');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Kentang Goreng Keju','assets/menu/grilled_cheese.jpg','Makanan',22000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kentang Goreng Keju');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Kentang Goreng BBQ','assets/menu/grilled_cheese.jpg','Makanan',22000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kentang Goreng BBQ');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Mie Rebus Original','assets/menu/grilled_cheese.jpg','Makanan',16000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Rebus Original');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Mie Rebus Telur','assets/menu/grilled_cheese.jpg','Makanan',20000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Rebus Telur');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Mie Goreng Original','assets/menu/grilled_cheese.jpg','Makanan',17000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Goreng Original');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Mie Goreng Spesial','assets/menu/grilled_cheese.jpg','Makanan',23000,18 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Goreng Spesial');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Nasi Goreng Senja','assets/menu/grilled_cheese.jpg','Makanan',25000,18 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Nasi Goreng Senja');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Sosis Bakar','assets/menu/grilled_cheese.jpg','Makanan',18000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Sosis Bakar');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Nugget Ayam','assets/menu/grilled_cheese.jpg','Makanan',19000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Nugget Ayam');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Pisang Goreng','assets/menu/cinnamon_roll.jpg','Makanan',16000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Pisang Goreng');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Pisang Cokelat','assets/menu/brownies.jpg','Makanan',19000,18 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Pisang Cokelat');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Roti Maryam Cokelat','assets/menu/grilled_cheese.jpg','Makanan',18000,18 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Roti Maryam Cokelat');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Toast Telur Keju','assets/menu/grilled_cheese.jpg','Makanan',24000,15 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Toast Telur Keju');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Chicken Katsu Rice','assets/menu/grilled_cheese.jpg','Makanan',29000,12 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Chicken Katsu Rice');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Onion Rings','assets/menu/grilled_cheese.jpg','Makanan',19000,18 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Onion Rings');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Mix Platter','assets/menu/grilled_cheese.jpg','Makanan',32000,12 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mix Platter');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok) SELECT 'Singkong Goreng','assets/menu/grilled_cheese.jpg','Makanan',16000,20 FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Singkong Goreng');

-- Sumber pembaruan: upgrade_v18.sql
-- KEDAI KOPI SENJA V18
-- Jalankan sekali pada database kedai_kopi_senja yang sudah ada.
-- Perbaiki gambar menu makanan yang sebelumnya memakai foto produk lain.
UPDATE menu SET gambar='assets/menu/kentang_goreng_real.jpg'
WHERE nama_menu LIKE 'Kentang Goreng%';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg'
WHERE nama_menu LIKE 'Mie Rebus%';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg'
WHERE nama_menu LIKE 'Mie Goreng%';
UPDATE menu SET gambar='assets/menu/chicken_katsu_rice_real.jpg'
WHERE nama_menu LIKE 'Nasi Goreng%';
UPDATE menu SET gambar='assets/menu/brownies.jpg'
WHERE nama_menu IN ('Sosis Bakar','Nugget Ayam','Pisang Goreng','Pisang Cokelat',
'Onion Rings','Singkong Goreng','Toast Telur Keju','Roti Maryam Cokelat',
'Chicken Katsu Rice','Dimsum Ayam','Cireng Bumbu Rujak','Chicken Wings');

-- Menu tambahan baru. Aman dijalankan ulang dan tidak menggandakan nama menu.
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Kuah Seafood','assets/menu/indomie_kuah_susu_real.jpg','Makanan',26000,15
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Kuah Seafood');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Nyemek Spesial','assets/menu/indomie_kuah_susu_real.jpg','Makanan',23000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Nyemek Spesial');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Kentang Wedges','assets/menu/kentang_goreng_real.jpg','Makanan',21000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kentang Wedges');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Chicken Wings BBQ','assets/menu/brownies.jpg','Makanan',28000,15
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Chicken Wings BBQ');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Dimsum Ayam','assets/menu/brownies.jpg','Makanan',22000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Dimsum Ayam');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Cireng Bumbu Rujak','assets/menu/brownies.jpg','Makanan',16000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Cireng Bumbu Rujak');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Roti Maryam Cokelat Keju','assets/menu/brownies.jpg','Makanan',21000,16
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Roti Maryam Cokelat Keju');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Kentang Goreng Sambal Matah','assets/menu/kentang_goreng_real.jpg','Makanan',24000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kentang Goreng Sambal Matah');

-- Sumber pembaruan: upgrade_v19.sql
-- KEDAI KOPI SENJA V19: katalog tambahan siap pakai
-- Aman dijalankan berulang; tidak menggandakan nama menu.
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Kentang Goreng Original','assets/menu/kentang_goreng_real.jpg','Makanan',18000,25
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kentang Goreng Original');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Kentang Goreng Keju','assets/menu/kentang_goreng_real.jpg','Makanan',22000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kentang Goreng Keju');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Kentang Goreng BBQ','assets/menu/kentang_goreng_real.jpg','Makanan',22000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kentang Goreng BBQ');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Kentang Wedges','assets/menu/kentang_goreng_real.jpg','Makanan',21000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Kentang Wedges');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Rebus Original','assets/menu/indomie_kuah_susu_real.jpg','Makanan',16000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Rebus Original');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Rebus Telur','assets/menu/indomie_kuah_susu_real.jpg','Makanan',20000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Rebus Telur');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Rebus Seafood','assets/menu/indomie_kuah_susu_real.jpg','Makanan',26000,15
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Rebus Seafood');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Goreng Original','assets/menu/indomie_kuah_susu_real.jpg','Makanan',17000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Goreng Original');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Goreng Spesial','assets/menu/indomie_kuah_susu_real.jpg','Makanan',23000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Goreng Spesial');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Mie Nyemek Spesial','assets/menu/indomie_kuah_susu_real.jpg','Makanan',23000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Mie Nyemek Spesial');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Nasi Goreng Senja','assets/menu/chicken_katsu_rice_real.jpg','Makanan',25000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Nasi Goreng Senja');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Nasi Goreng Telur','assets/menu/chicken_katsu_rice_real.jpg','Makanan',22000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Nasi Goreng Telur');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Nasi Goreng Ayam','assets/menu/chicken_katsu_rice_real.jpg','Makanan',28000,15
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Nasi Goreng Ayam');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Es Jeruk Peras','assets/menu/es_jeruk_real.jpg','Non-Kopi',15000,25
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Es Jeruk Peras');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Es Jeruk Nipis','assets/menu/es_jeruk_real.jpg','Non-Kopi',13000,25
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Es Jeruk Nipis');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Es Teh Manis','assets/menu/es_teh_real.jpg','Non-Kopi',8000,30
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Es Teh Manis');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Es Teh Lemon','assets/menu/lemon_tea.jpg','Non-Kopi',16000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Es Teh Lemon');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Sosis Bakar','assets/menu/brownies.jpg','Makanan',18000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Sosis Bakar');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Nugget Ayam','assets/menu/brownies.jpg','Makanan',19000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Nugget Ayam');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Pisang Goreng','assets/menu/brownies.jpg','Makanan',16000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Pisang Goreng');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Pisang Cokelat','assets/menu/brownies.jpg','Makanan',19000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Pisang Cokelat');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Dimsum Ayam','assets/menu/brownies.jpg','Makanan',22000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Dimsum Ayam');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Cireng Bumbu Rujak','assets/menu/brownies.jpg','Makanan',16000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Cireng Bumbu Rujak');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Chicken Wings BBQ','assets/menu/brownies.jpg','Makanan',28000,15
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Chicken Wings BBQ');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Roti Bakar Cokelat Keju','assets/menu/grilled_cheese.jpg','Makanan',20000,18
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Roti Bakar Cokelat Keju');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Chicken Katsu Rice','assets/menu/chicken_katsu_rice_real.jpg','Makanan',29000,12
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Chicken Katsu Rice');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Telur Setengah Matang','assets/menu/brownies.jpg','Makanan',12000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Telur Setengah Matang');

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Indomie Kuah Susu','assets/menu/indomie_kuah_susu_real.jpg','Makanan',22000,15
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Indomie Kuah Susu');

UPDATE menu SET gambar='assets/menu/kentang_goreng_real.jpg' WHERE nama_menu LIKE 'Kentang%';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg' WHERE nama_menu LIKE 'Mie Rebus%' OR nama_menu LIKE 'Mie Kuah%' OR nama_menu='Indomie Kuah Susu';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg' WHERE nama_menu LIKE 'Mie Goreng%' OR nama_menu LIKE 'Mie Nyemek%';
UPDATE menu SET gambar='assets/menu/chicken_katsu_rice_real.jpg' WHERE nama_menu LIKE 'Nasi Goreng%' OR nama_menu='Chicken Katsu Rice';
UPDATE menu SET gambar='assets/menu/es_jeruk_real.jpg' WHERE nama_menu LIKE 'Es Jeruk%';
UPDATE menu SET gambar='assets/menu/es_teh_real.jpg' WHERE nama_menu='Es Teh Manis';

-- Samakan identitas semua akun sesuai permintaan.
UPDATE users SET nama='MUHAMAD MEMI';

-- Sumber pembaruan: update_menu_foto.sql
UPDATE menu SET gambar='assets/menu/kopi_senja.jpg' WHERE nama_menu IN ('Kopi Senja','Kopi Susu Gula Aren');
UPDATE menu SET gambar='assets/menu/cold_brew.jpg' WHERE nama_menu='Americano';
UPDATE menu SET gambar='assets/menu/cappuccino.jpg' WHERE nama_menu='Cappuccino';
UPDATE menu SET gambar='assets/menu/matcha_latte.jpg' WHERE nama_menu='Matcha Latte';
UPDATE menu SET gambar='assets/menu/cokelat_mocha.jpg' WHERE nama_menu IN ('Cokelat','Chocolate','Mocha');
UPDATE menu SET gambar='assets/menu/grilled_cheese.jpg' WHERE nama_menu='Roti Bakar';

INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Espresso','assets/menu/espresso.jpg','Kopi',14000,20
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Espresso');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Croissant','assets/menu/croissant.jpg','Makanan',18000,12
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Croissant');
INSERT INTO menu (nama_menu,gambar,kategori,harga,stok)
SELECT 'Cinnamon Roll','assets/menu/cinnamon_roll.jpg','Makanan',19000,12
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE nama_menu='Cinnamon Roll');

-- Sumber pembaruan: perbaikan_gambar_menu.sql
-- Perbaikan gambar menu Kedai Kopi Senja
UPDATE menu SET gambar='assets/menu/kentang_goreng_real.jpg' WHERE nama_menu LIKE 'Kentang%';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg' WHERE nama_menu LIKE 'Mie Rebus%';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg' WHERE nama_menu LIKE 'Mie Goreng%' OR nama_menu LIKE 'Mie Nyemek%';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg' WHERE nama_menu LIKE 'Indomie Kuah%';
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg' WHERE nama_menu LIKE 'Nasi Goreng%';
UPDATE menu SET gambar='assets/menu/es_jeruk_real.jpg' WHERE nama_menu LIKE 'Es Jeruk%';
UPDATE menu SET gambar='assets/menu/es_teh_real.jpg' WHERE nama_menu LIKE 'Es Teh%';
UPDATE menu SET gambar='assets/menu/brownies.jpg' WHERE nama_menu LIKE 'Sosis Bakar%';
UPDATE menu SET gambar='assets/menu/brownies.jpg' WHERE nama_menu LIKE 'Nugget%';
UPDATE menu SET gambar='assets/menu/brownies.jpg' WHERE nama_menu LIKE 'Pisang Goreng%';
UPDATE menu SET gambar='assets/menu/brownies.jpg' WHERE nama_menu LIKE 'Pisang Cokelat%';
UPDATE menu SET gambar='assets/menu/dimsum_real.jpg' WHERE nama_menu LIKE 'Dimsum%';
UPDATE menu SET gambar='assets/menu/cireng_real.jpg' WHERE nama_menu LIKE 'Cireng%';
UPDATE menu SET gambar='assets/menu/chicken_wings_real.jpg' WHERE nama_menu LIKE 'Chicken Wings%';
UPDATE menu SET gambar='assets/menu/grilled_cheese.jpg' WHERE nama_menu LIKE 'Roti Bakar Cokelat%';
UPDATE menu SET gambar='assets/menu/chicken_katsu_rice_real.jpg' WHERE nama_menu LIKE 'Chicken Katsu%';


-- =====================================================
-- KOREKSI FINAL FOTO MENU KEDAI KOPI SENJA
-- Hanya menggunakan foto yang benar-benar tersedia di assets/menu.
-- Jalankan bagian ini setelah database lama diimpor.
-- =====================================================
UPDATE menu SET gambar='assets/menu/kopi_senja.jpg' WHERE LOWER(TRIM(nama_menu))='kopi senja';
UPDATE menu SET gambar='assets/menu/kopi_susu_gula_aren.jpg' WHERE LOWER(TRIM(nama_menu))='kopi susu gula aren';
UPDATE menu SET gambar='assets/menu/americano.jpg' WHERE LOWER(TRIM(nama_menu))='americano';
UPDATE menu SET gambar='assets/menu/espresso.jpg' WHERE LOWER(TRIM(nama_menu))='espresso';
UPDATE menu SET gambar='assets/menu/cappuccino.jpg' WHERE LOWER(TRIM(nama_menu))='cappuccino';
UPDATE menu SET gambar='assets/menu/cafe_latte.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('cafe latte','vanilla latte','flat white','spanish latte','hazelnut latte','oat milk latte');
UPDATE menu SET gambar='assets/menu/caramel_macchiato.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('caramel macchiato','butterscotch latte');
UPDATE menu SET gambar='assets/menu/cold_brew.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('cold brew','kopi kelapa');
UPDATE menu SET gambar='assets/menu/cokelat_mocha.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('mocha');
UPDATE menu SET gambar='assets/menu/matcha_latte.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('matcha latte','dirty matcha','hojicha latte','抹茶 strawberry');
UPDATE menu SET gambar='assets/menu/chocolate.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('cokelat','chocolate','signature chocolate');
UPDATE menu SET gambar='assets/menu/lemon_tea.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('lemon tea','iced lemon tea','lychee tea','peach tea','passion fruit tea','yuzu honey','es teh lemon','blue ocean soda');
UPDATE menu SET gambar='assets/menu/es_teh_real.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('es teh manis');
UPDATE menu SET gambar='assets/menu/es_jeruk_real.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('es jeruk peras','es jeruk nipis');
UPDATE menu SET gambar='assets/menu/chicken_katsu_rice_real.jpg' WHERE LOWER(TRIM(nama_menu))='chicken katsu rice';
UPDATE menu SET gambar='assets/menu/chicken_wings_real.jpg' WHERE LOWER(TRIM(nama_menu))='chicken wings bbq';
UPDATE menu SET gambar='assets/menu/dimsum_real.jpg' WHERE LOWER(TRIM(nama_menu))='dimsum ayam';
UPDATE menu SET gambar='assets/menu/cireng_real.jpg' WHERE LOWER(TRIM(nama_menu))='cireng bumbu rujak';
UPDATE menu SET gambar='assets/menu/kentang_goreng_real.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('french fries','kentang goreng original','kentang goreng keju','kentang goreng bbq','kentang wedges');
UPDATE menu SET gambar='assets/menu/indomie_kuah_susu_real.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('mie rebus original','mie rebus telur','mie rebus seafood','mie goreng original','mie goreng spesial','mie nyemek spesial','indomie kuah susu');
UPDATE menu SET gambar='assets/menu/croissant.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('croissant','butter croissant');
UPDATE menu SET gambar='assets/menu/cinnamon_roll.jpg' WHERE LOWER(TRIM(nama_menu))='cinnamon roll';
UPDATE menu SET gambar='assets/menu/brownies.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('brownies','fudgy brownies');
UPDATE menu SET gambar='assets/menu/grilled_cheese.jpg' WHERE LOWER(TRIM(nama_menu)) IN ('grilled cheese','grilled cheese sandwich','roti bakar','roti bakar cokelat keju','garlic bread','mac & cheese');

-- Untuk menu yang belum memiliki foto produk yang sesuai, kosongkan gambar.
-- Halaman transaksi akan menampilkan placeholder, bukan foto produk lain.
UPDATE menu SET gambar='' WHERE LOWER(TRIM(nama_menu)) IN (
 'strawberry milk','taro milk','red velvet latte','mango yakult','strawberry mojito',
 'chicken popcorn','chicken sandwich','beef burger','tuna sandwich',
 'waffle classic','pancake maple','banana bread','cheesecake','tiramisu',
 'cookies choco chip','donut glaze','nasi goreng senja','nasi goreng telur',
 'nasi goreng ayam','sosis bakar','nugget ayam','pisang goreng','pisang cokelat',
 'roti maryam cokelat','toast telur keju','onion rings','mix platter',
 'singkong goreng','telur setengah matang'
);

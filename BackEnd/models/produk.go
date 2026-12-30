package models

import
"time"

type Produk struct{
ID uint`gorm:"primaryKey" json:"id"`
NamaProduk string`gorm:"type:varchar(70)" json:"nama_produk"`
Gambar string`gorm:"type:varchar(255)" json:"gambar"`
Kategori string `gorm:"type:enum('elektronik','furnitur','makanan','aksesoris');not null;default:'makanan'" json:"kategori"`
Deskripsi string`gorm:"type:text(200)" json:"deskripsi"`
Stok int`gorm:"type:integer" json:"stok"`
Harga int`gorm:"type:integer" json:"harga"`
Status string `gorm:"type:enum('aktif', 'nonaktif'); not null; default:'aktif'" json:"status"`
CreatedAt time.Time `json:"created_at"`
UpdatedAt time.Time `json:"updated_at"`
}

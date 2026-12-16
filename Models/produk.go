package models

import 
"time"

type Produk struct{
	ID uint`gorm:"primaryKey" json:"id"`
	NamaProduk string`gorm:"type:varchar(70)" json:"nama_produk"`
	Deskripsi string`gorm:"type:text(200)" json:"deskripsi"`
	Stok int`gorm:"type:integer" json:"stok"`
	Harga int`gorm:"type:integer" json:"harga"`
	CreatedAt    time.Time `json:"created_at"`
	UpdatedAt    time.Time `json:"updated_at"`
	}
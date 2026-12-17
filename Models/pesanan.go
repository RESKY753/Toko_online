package models

import
"time"

type Pesanan struct{
	ID uint`gorm:"primaryKey" json:"id"`
	UserId int64`gorm:"not null" json:"user_id"`
	ProdukId int64`gorm:"not null" json:"produk_id"`
	Status string`gorm:"type:enum('sedang dikemas','dikirim','di gudang', 'sedang diantar', 'pesanan sampai', 'pesanan selesai', 'pesanan direturn'); default:'sedang dikemas'" json:"status"`
	Qty int64`gorm:"type:integer; not null" json:"qty"`
	Total int64`gorm:"type:integer; not null" json:"total"`
	CreatedAt    time.Time `json:"created_at"`
	UpdatedAt    time.Time `json:"updated_at"`

	User User `gorm:"foreignKey:UserId;references:Id" json:"user"`
	Produk Produk `gorm:"foreignKey:ProdukId;references:Id" json:"produk"`
}
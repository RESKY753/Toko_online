package models

import
"time"

type Pesanan struct{
	ID uint`gorm:"primaryKey" json:"id"`
	UserId int64`gorm:"not null" json:"user_id"`
	ProdukId int64`gorm:"not null" json:"produk_id"`
	Qty int64`gorm:"type:integer; not null" json:"qty"`
	CreatedAt    time.Time `json:"created_at"`
	UpdatedAt    time.Time `json:"updated_at"`

	User User `gorm:"foreignKey:UserId;references:Id" json:"user"`
	Produk User `gorm:"foreignKey:ProdukId;references:Id" json:"produk"`
}
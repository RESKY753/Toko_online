package models


type Keranjang struct{
	ID uint`gorm:"primaryKey" json:"id"`
	UserId int64`gorm:"not null" json:"user_id"`
	ProdukId int64`gorm:"not null" json:"produk_id"`

	User User `gorm:"foreignKey:UserId;references:Id" json:"user"`
	Produk User `gorm:"foreignKey:ProdukId;references:Id" json:"produk"`

}
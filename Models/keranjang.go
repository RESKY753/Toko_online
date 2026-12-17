package models


type Keranjang struct{
	ID uint`gorm:"primaryKey" json:"id"`
	UserId int64`gorm:"not null" json:"user_id"`
	ProdukId int64`gorm:"not null" json:"produk_id"`
	Jumlah int `gorm:"type:int; not null" json:"jumlah"`

	User User `gorm:"foreignKey:UserId;references:Id" json:"user"`
	Produk Produk `gorm:"foreignKey:ProdukId;references:Id" json:"produk"`

}
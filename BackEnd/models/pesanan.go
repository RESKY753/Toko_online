package models

import "time"

type Pesanan struct {
	ID            uint      `gorm:"primaryKey" json:"id"`
	UserId        int64     `gorm:"not null" json:"user_id"`
	ProdukId      int64     `gorm:"not null" json:"produk_id"`
	OrderID       string    `gorm:"type:varchar(100);unique;not null" json:"order_id"`
	Qty           int64     `gorm:"type:integer;not null" json:"qty"`
	Total         int64     `gorm:"type:integer;not null" json:"total"`
	PaymentStatus string    `gorm:"type:enum('pending','paid','expired','failed');default:'pending'" json:"payment_status"`
	Status        string    `gorm:"type:enum('sedang dikemas','dikirim','di gudang','sedang diantar','pesanan sampai','pesanan selesai','pesanan direturn', 'dibatalkan');default:'sedang dikemas'" json:"status"`
	SnapToken     string    `gorm:"type:varchar(255)" json:"snap_token"`
	RedirectURL   string    `gorm:"type:text" json:"redirect_url"`
	Alamat        string    `gorm:"type:text" json:"alamat"`
	CreatedAt     time.Time `json:"created_at"`
	UpdatedAt     time.Time `json:"updated_at"`

	User   User   `gorm:"foreignKey:UserId;references:Id" json:"user"`
	Produk Produk `gorm:"foreignKey:ProdukId;references:Id" json:"produk"`
}
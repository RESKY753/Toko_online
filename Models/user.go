package models

import "time"

type User struct {
	ID           uint      `gorm:"primaryKey" json:"id"`
	Username     string    `gorm:"type:varchar(40);uniqueIndex;not null" json:"username"`
	Email        string    `gorm:"type:varchar(80);uniqueIndex;not null" json:"email"`
	Password     string    `gorm:"type:varchar(100);not null" json:"-"` // json:"-" agar password tidak bocor saat GET user
	NoHP         string    `gorm:"type:varchar(15)" json:"no_hp"`
	Alamat       string    `gorm:"type:text" json:"alamat"`
	JenisKelamin string    `gorm:"type:enum('Laki-laki','Perempuan');default:'Laki-laki'" json:"jenis_kelamin"`
	Role         string    `gorm:"type:enum('admin','customer');default:'customer'" json:"role"`
	CreatedAt    time.Time `json:"created_at"`
	UpdatedAt    time.Time `json:"updated_at"`
}
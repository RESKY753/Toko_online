package models

import (

	"gorm.io/gorm"
	"gorm.io/driver/mysql"
	
)

var DB *gorm.DB
 
func ConnectDatabase(){
	database, err := gorm.Open(mysql.Open("root:@tcp(localhost:3306)/toko_online?parseTime=true"))

	if err != nil{
		panic(err)
	}
	if err := database.AutoMigrate(&User{}, &Produk{}, &Pesanan{}, &Keranjang{}); err != nil {
	panic("Gagal migrate tabel: " + err.Error())
	}

	DB = database
}
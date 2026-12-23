package main

import (
	routes "github.com/RESKY753/Toko_online/routes"
	"github.com/RESKY753/Toko_online/models"
	// "github.com/RESKY753/Toko_online/routes"
	"github.com/gin-gonic/gin"
	"log" // <-- tambahkan ini

	"github.com/joho/godotenv" // <-- tambahkan ini
	// ... biarkan import kamu yang lain tetap ada di sini
)

func main() {
	r := gin.Default()

	if err := godotenv.Load(); err != nil {
    log.Println("File .env tidak ditemukan:", err)
}
	models.ConnectDatabase()

	routes.SetupRoutes(r)

	r.Run() // Default berjalan di port :8080
}
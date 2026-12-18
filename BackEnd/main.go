package main

import (
	routes "github.com/RESKY753/Toko_online/routes"
	"github.com/RESKY753/Toko_online/models"
	// "github.com/RESKY753/Toko_online/routes"
	"github.com/gin-gonic/gin"
)

func main() {
	r := gin.Default()

	models.ConnectDatabase()

	routes.SetupRoutes(r)

	r.Run() // Default berjalan di port :8080
}
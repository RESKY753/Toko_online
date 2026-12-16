package main

import (
	"github.com/RESKY753/Toko_online/Models"
	"github.com/RESKY753/Toko_online/Routes"
	"github.com/gin-gonic/gin"
)

func main() {
	r := gin.Default()

	models.ConnectDatabase()

	Routes.SetupRoutes(r)

	r.Run()
}

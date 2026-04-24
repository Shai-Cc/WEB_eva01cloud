# Evaluación Arquitectura MultiCloud

Aplicación web simple desarrollada para la Evaluación Sumativa 01 de Arquitectura MultiCloud.

## Arquitectura

Internet → EC2 pública → RDS privada

## Servicios utilizados

- Amazon VPC
- Subred pública
- Subred privada
- Internet Gateway
- Route Tables
- Security Groups
- Amazon EC2
- Amazon RDS MySQL
- Apache/httpd
- PHP

## Descripción

La aplicación permite guardar mensajes desde una página web desplegada en una instancia EC2.  
Los mensajes se almacenan en una base de datos MySQL creada en Amazon RDS.
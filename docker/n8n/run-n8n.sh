#!/bin/bash
# Despliegue o actualización del contenedor n8n en AWS EC2 manteniendo el volumen persistente n8n_data
# Uso: bash run-n8n.sh <IP_PUBLICA_N8N>

set -e

NEWIP="${1:-localhost}"

if sudo docker ps -a --format '{{.Names}}' | grep -q '^n8n$'; then
  echo "Deteniendo y reemplazando contenedor n8n previo (conservando volumen n8n_data)..."
  sudo docker stop n8n && sudo docker rm n8n
fi

sudo docker run -d --name n8n --restart always \
  -p 80:5678 -p 5678:5678 \
  -e N8N_HOST="$NEWIP" \
  -e WEBHOOK_URL="http://$NEWIP/" \
  -e N8N_WEBHOOK_URL="http://$NEWIP/" \
  -e N8N_CORS_ALLOWED_ORIGINS="*" \
  -e N8N_SECURE_COOKIE=false \
  -v n8n_data:/home/node/.n8n \
  n8nio/n8n

echo "n8n iniciado en http://$NEWIP/ (y puerto 5678)"
sudo docker ps --filter name=n8n


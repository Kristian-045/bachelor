#!/bin/bash

# Path to your .env file
ENV_FILE=".env"

# Check if .env exists
if [ ! -f "$ENV_FILE" ]; then
  echo "$ENV_FILE not found!"
  exit 1
fi

# Generate 32 bytes of random data and encode in base64
KEY="base64:$(openssl rand -base64 32)"

# Check if APP_KEY already exists in .env
if grep -q "^APP_KEY=" "$ENV_FILE"; then
  # Replace existing key
  sed -i "s|^APP_KEY=.*|APP_KEY=$KEY|" "$ENV_FILE"
  echo "APP_KEY updated in $ENV_FILE"
else
  # Append key
  echo "APP_KEY=$KEY" >> "$ENV_FILE"
  echo "APP_KEY added to $ENV_FILE"
fi

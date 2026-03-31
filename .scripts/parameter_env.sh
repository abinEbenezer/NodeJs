#!/bin/bash
location=$(dirname "$(readlink -f "$0")")
output=$(aws ssm get-parameters-by-path --region ap-south-1 --path /nimbus/xb_franchise/production/ --with-decryption --max-items 500)
while IFS= read -r line; do
    name=$(echo "$line" | jq -r '.Name')
    value=$(echo "$line" | jq -r '.Value' | xargs)
    key=$(basename "$name")
     if [ "$value" == "NULL" ]; then
        value_quotes="$value"
    else
        value_quotes="'$value'"
    fi
    if ! grep -q "^$key=" "$location/../.env"; then
        echo "Adding $key to $location/../.env file"
        echo "$key=$value_quotes" >> "$location/../.env"
    else
        echo "$key is already present in .env file"
    fi
done < <(echo "$output" | jq -c '.Parameters[]')
#!/usr/bin/env bash
set -e

BASE_URL="http://127.0.0.1:8000/api"
TRIP_ID=1          # <-- ajusta al id real que te devolvió /trips/active
STEPS=40            # cantidad de puntos a simular
INTERVAL=3          # segundos entre cada envío

# Coordenadas aprox: Plaza Venezuela -> Ciudad Universitaria (UCV), Caracas
# Ajusta a las que usaste en tu RouteSeeder para que el bus se mueva
# dentro de la polyline que dibuja el mapa.
ORIGIN_LAT=10.4995
ORIGIN_LNG=-66.8891
DEST_LAT=10.4890
DEST_LNG=-66.8925

# Alternativa: auto-detectar el trip activo en vez de hardcodearlo
# TRIP_ID=$(curl -s "$BASE_URL/trips/active" | jq -r '.data.id')

echo "Simulando bus en trip_id=$TRIP_ID · $STEPS pasos cada ${INTERVAL}s"
echo "Ctrl+C para detener"
echo

for i in $(seq 0 "$STEPS"); do
  fraction=$(echo "scale=6; $i / $STEPS" | bc)
  lat=$(echo "scale=7; $ORIGIN_LAT + ($DEST_LAT - $ORIGIN_LAT) * $fraction" | bc)
  lng=$(echo "scale=7; $ORIGIN_LNG + ($DEST_LNG - $ORIGIN_LNG) * $fraction" | bc)

  http_code=$(curl -s -o /tmp/bus_resp.json -w "%{http_code}" \
    -X POST "$BASE_URL/trips/$TRIP_ID/locations" \
    -H "Content-Type: application/json" \
    -H "Accept: application/json" \
    -d "{\"lat\": $lat, \"lng\": $lng}")

  echo "[$i/$STEPS] lat=$lat lng=$lng -> HTTP $http_code"

  if [ "$http_code" -ge 400 ]; then
    echo "  Error: $(cat /tmp/bus_resp.json)"
  fi

  sleep "$INTERVAL"
done

echo "Simulación terminada."

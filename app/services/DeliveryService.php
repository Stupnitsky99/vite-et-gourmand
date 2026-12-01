<?php

declare(strict_types=1);

class DeliveryService
{
    private const DEPART_ADDRESS =
        '25 Rue Charles Domercq, 33800 Bordeaux';

    private const GEOCODING_URL =
        'https://data.geopf.fr/geocodage/search/';

    private const ROUTING_URL =
        'https://router.project-osrm.org/route/v1/driving/';

    /**
     * Effectuer une requete HTTP GET.
     */
    private function getJson(
        string $url
    ): array {
        $ch = curl_init($url);

        if ($ch === false) {
            throw new RuntimeException(
                'Impossible d initialiser cURL.'
            );
        }

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CONNECTTIMEOUT => 5,
            CURLOPT_TIMEOUT => 12,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_USERAGENT => 'ViteEtGourmand/1.0',
            CURLOPT_HTTPHEADER => [
                'Accept: application/json'
            ]
        ]);

        $response = curl_exec($ch);

        $status = curl_getinfo(
            $ch,
            CURLINFO_HTTP_CODE
        );

        $error = curl_error($ch);

        curl_close($ch);

        if ($response === false || $status !== 200) {
            throw new RuntimeException(
                'Service de cartographie indisponible. '
                . $error
            );
        }

        $data = json_decode(
            $response,
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        if (!is_array($data)) {
            throw new RuntimeException(
                'Reponse cartographique invalide.'
            );
        }

        return $data;
    }

    /**
     * Rechercher les coordonnees GPS d'une adresse.
     *
     * @return array{lon: float, lat: float, city: string}
     */
    private function geocode(
        string $address
    ): array {
        $url = self::GEOCODING_URL
            . '?q=' . rawurlencode($address)
            . '&limit=1';

        $data = $this->getJson($url);

        $feature = $data['features'][0] ?? null;

        if (!is_array($feature)) {
            throw new RuntimeException(
                'Adresse introuvable.'
            );
        }

        $coordinates =
            $feature['geometry']['coordinates'] ?? null;

        $city =
            $feature['properties']['city'] ?? '';

        if (
            !is_array($coordinates) ||
            count($coordinates) < 2 ||
            !is_numeric($coordinates[0]) ||
            !is_numeric($coordinates[1])
        ) {
            throw new RuntimeException(
                'Coordonnees GPS invalides.'
            );
        }

        return [
            'lon' => (float) $coordinates[0],
            'lat' => (float) $coordinates[1],
            'city' => (string) $city
        ];
    }

    /**
     * Calculer une distance routiere en kilometres.
     */
    private function getRoadDistance(
        array $start,
        array $destination
    ): float {
        $coordinates = sprintf(
            '%.6F,%.6F;%.6F,%.6F',
            $start['lon'],
            $start['lat'],
            $destination['lon'],
            $destination['lat']
        );

        $url = self::ROUTING_URL
            . $coordinates
            . '?overview=false';

        $data = $this->getJson($url);

        if (
            ($data['code'] ?? '') !== 'Ok' ||
            !isset($data['routes'][0]['distance'])
        ) {
            throw new RuntimeException(
                'Impossible de calculer la distance.'
            );
        }

        $distanceMeters =
            (float) $data['routes'][0]['distance'];

        if (
            !is_finite($distanceMeters) ||
            $distanceMeters < 0
        ) {
            throw new RuntimeException(
                'Distance routiere invalide.'
            );
        }

        return $distanceMeters / 1000;
    }

    /**
     * Calculer les frais de livraison en centimes.
     *
     * Bordeaux : gratuit.
     * Hors Bordeaux : 500 centimes + 59 centimes/km.
     *
     * @return array{
     *     distance_km: float,
     *     frais_centimes: int,
     *     ville: string
     * }
     */
    public function calculate(
        string $address,
        string $city
    ): array {
        $address = trim($address);
        $city = trim($city);

        if ($address === '' || $city === '') {
            throw new InvalidArgumentException(
                'Adresse de livraison incomplete.'
            );
        }

        $destination = $this->geocode(
            $address . ', ' . $city . ', France'
        );

        $resolvedCity = trim($destination['city']);

        if ($resolvedCity === '') {
            throw new RuntimeException(
                'Ville de livraison non identifiee.'
            );
        }

        // Normaliser la ville pour la comparaison.
        $normalizedCity = mb_strtolower(
            $resolvedCity,
            'UTF-8'
        );

        // Livraison dans la commune de Bordeaux.
        if ($normalizedCity === 'bordeaux') {
            return [
                'distance_km' => 0.0,
                'frais_centimes' => 0,
                'ville' => $resolvedCity
            ];
        }

        // Geolocaliser notre laboratoire.
        $start = $this->geocode(
            self::DEPART_ADDRESS
        );

        // Calculer la distance routiere.
        $distanceKm = $this->getRoadDistance(
            $start,
            $destination
        );

        // 5 euros fixes + 0,59 euro/km.
        // Arrondi au centime.
        $fraisCentimes = 500 + (int) round(
            $distanceKm * 59,
            0,
            PHP_ROUND_HALF_UP
        );

        return [
            'distance_km' => round($distanceKm, 2),
            'frais_centimes' => $fraisCentimes,
            'ville' => $resolvedCity
        ];
    }
}

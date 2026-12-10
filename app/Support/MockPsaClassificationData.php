<?php

namespace App\Support;

class MockPsaClassificationData
{
    /**
     * Sanitized PSA Q2_2026 responses supplied on 2026-12-10.
     * https://psa.gov.ph/classification/psgc/barangays/1381500000
     * https://psa.gov.ph/classification/psgc/barangays/1381701000
     *
     * @var list<array{code: string, area_name: string, correspondence_code: string, geographic_level: string, reg: int, prv: int, mun: int, bgy: int, version: string}>
     */
    private const BARANGAYS = [
        ['code' => '1381500001', 'area_name' => 'Tanyag', 'correspondence_code' => '0137607001', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 1, 'version' => 'Q2_2026'],
        ['code' => '1381500002', 'area_name' => 'Bagumbayan', 'correspondence_code' => '0137607002', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 2, 'version' => 'Q2_2026'],
        ['code' => '1381500003', 'area_name' => 'Bambang', 'correspondence_code' => '0137607003', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 3, 'version' => 'Q2_2026'],
        ['code' => '1381500004', 'area_name' => 'Calzada', 'correspondence_code' => '0137607004', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 4, 'version' => 'Q2_2026'],
        ['code' => '1381500005', 'area_name' => 'Hagonoy', 'correspondence_code' => '0137607005', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 5, 'version' => 'Q2_2026'],
        ['code' => '1381500006', 'area_name' => 'Ibayo-Tipas', 'correspondence_code' => '0137607006', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 6, 'version' => 'Q2_2026'],
        ['code' => '1381500007', 'area_name' => 'Ligid-Tipas', 'correspondence_code' => '0137607007', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 7, 'version' => 'Q2_2026'],
        ['code' => '1381500008', 'area_name' => 'Lower Bicutan', 'correspondence_code' => '0137607008', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 8, 'version' => 'Q2_2026'],
        ['code' => '1381500009', 'area_name' => 'Maharlika Village', 'correspondence_code' => '0137607009', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 9, 'version' => 'Q2_2026'],
        ['code' => '1381500010', 'area_name' => 'Napindan', 'correspondence_code' => '0137607010', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 10, 'version' => 'Q2_2026'],
        ['code' => '1381500011', 'area_name' => 'Palingon', 'correspondence_code' => '0137607011', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 11, 'version' => 'Q2_2026'],
        ['code' => '1381500012', 'area_name' => 'Santa Ana', 'correspondence_code' => '0137607012', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 12, 'version' => 'Q2_2026'],
        ['code' => '1381500013', 'area_name' => 'Central Signal Village', 'correspondence_code' => '0137607013', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 13, 'version' => 'Q2_2026'],
        ['code' => '1381500014', 'area_name' => 'Tuktukan', 'correspondence_code' => '0137607014', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 14, 'version' => 'Q2_2026'],
        ['code' => '1381500015', 'area_name' => 'Upper Bicutan', 'correspondence_code' => '0137607015', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 15, 'version' => 'Q2_2026'],
        ['code' => '1381500016', 'area_name' => 'Ususan', 'correspondence_code' => '0137607016', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 16, 'version' => 'Q2_2026'],
        ['code' => '1381500017', 'area_name' => 'Wawa', 'correspondence_code' => '0137607017', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 17, 'version' => 'Q2_2026'],
        ['code' => '1381500018', 'area_name' => 'Western Bicutan', 'correspondence_code' => '0137607018', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 18, 'version' => 'Q2_2026'],
        ['code' => '1381500019', 'area_name' => 'Central Bicutan', 'correspondence_code' => '0137607019', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 19, 'version' => 'Q2_2026'],
        ['code' => '1381500020', 'area_name' => 'Fort Bonifacio', 'correspondence_code' => '0137607020', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 20, 'version' => 'Q2_2026'],
        ['code' => '1381500021', 'area_name' => 'Katuparan', 'correspondence_code' => '0137607021', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 21, 'version' => 'Q2_2026'],
        ['code' => '1381500022', 'area_name' => 'New Lower Bicutan', 'correspondence_code' => '0137607022', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 22, 'version' => 'Q2_2026'],
        ['code' => '1381500023', 'area_name' => 'North Daang Hari', 'correspondence_code' => '0137607023', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 23, 'version' => 'Q2_2026'],
        ['code' => '1381500024', 'area_name' => 'North Signal Village', 'correspondence_code' => '0137607024', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 24, 'version' => 'Q2_2026'],
        ['code' => '1381500025', 'area_name' => 'Pinagsama', 'correspondence_code' => '0137607025', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 25, 'version' => 'Q2_2026'],
        ['code' => '1381500026', 'area_name' => 'San Miguel', 'correspondence_code' => '0137607026', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 26, 'version' => 'Q2_2026'],
        ['code' => '1381500027', 'area_name' => 'South Daang Hari', 'correspondence_code' => '0137607027', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 27, 'version' => 'Q2_2026'],
        ['code' => '1381500028', 'area_name' => 'South Signal Village', 'correspondence_code' => '0137607028', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 28, 'version' => 'Q2_2026'],
        ['code' => '1381500029', 'area_name' => 'Cembo', 'correspondence_code' => '0137602003', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 29, 'version' => 'Q2_2026'],
        ['code' => '1381500030', 'area_name' => 'Comembo', 'correspondence_code' => '0137602004', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 30, 'version' => 'Q2_2026'],
        ['code' => '1381500031', 'area_name' => 'East Rembo', 'correspondence_code' => '0137602007', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 31, 'version' => 'Q2_2026'],
        ['code' => '1381500032', 'area_name' => 'Pembo', 'correspondence_code' => '0137602016', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 32, 'version' => 'Q2_2026'],
        ['code' => '1381500033', 'area_name' => 'Pitogo', 'correspondence_code' => '0137602019', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 33, 'version' => 'Q2_2026'],
        ['code' => '1381500034', 'area_name' => 'Post Proper Northside', 'correspondence_code' => '0137602021', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 34, 'version' => 'Q2_2026'],
        ['code' => '1381500035', 'area_name' => 'Post Proper Southside', 'correspondence_code' => '0137602022', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 35, 'version' => 'Q2_2026'],
        ['code' => '1381500036', 'area_name' => 'Rizal', 'correspondence_code' => '0137602033', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 36, 'version' => 'Q2_2026'],
        ['code' => '1381500037', 'area_name' => 'South Cembo', 'correspondence_code' => '0137602028', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 37, 'version' => 'Q2_2026'],
        ['code' => '1381500038', 'area_name' => 'West Rembo', 'correspondence_code' => '0137602032', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 38, 'version' => 'Q2_2026'],
        ['code' => '1381701001', 'area_name' => 'Aguho', 'correspondence_code' => '0137606001', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 817, 'mun' => 1, 'bgy' => 1, 'version' => 'Q2_2026'],
        ['code' => '1381701002', 'area_name' => 'Magtanggol', 'correspondence_code' => '0137606002', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 817, 'mun' => 1, 'bgy' => 2, 'version' => 'Q2_2026'],
        ['code' => '1381701003', 'area_name' => 'Martires Del 96', 'correspondence_code' => '0137606003', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 817, 'mun' => 1, 'bgy' => 3, 'version' => 'Q2_2026'],
        ['code' => '1381701004', 'area_name' => 'Poblacion', 'correspondence_code' => '0137606004', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 817, 'mun' => 1, 'bgy' => 4, 'version' => 'Q2_2026'],
        ['code' => '1381701005', 'area_name' => 'San Pedro', 'correspondence_code' => '0137606005', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 817, 'mun' => 1, 'bgy' => 5, 'version' => 'Q2_2026'],
        ['code' => '1381701006', 'area_name' => 'San Roque', 'correspondence_code' => '0137606006', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 817, 'mun' => 1, 'bgy' => 6, 'version' => 'Q2_2026'],
        ['code' => '1381701007', 'area_name' => 'Santa Ana', 'correspondence_code' => '0137606007', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 817, 'mun' => 1, 'bgy' => 7, 'version' => 'Q2_2026'],
        ['code' => '1381701008', 'area_name' => 'Santo Rosario-Kanluran', 'correspondence_code' => '0137606008', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 817, 'mun' => 1, 'bgy' => 8, 'version' => 'Q2_2026'],
        ['code' => '1381701009', 'area_name' => 'Santo Rosario-Silangan', 'correspondence_code' => '0137606009', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 817, 'mun' => 1, 'bgy' => 9, 'version' => 'Q2_2026'],
        ['code' => '1381701010', 'area_name' => 'Tabacalera', 'correspondence_code' => '0137606010', 'geographic_level' => 'Bgy', 'reg' => 13, 'prv' => 817, 'mun' => 1, 'bgy' => 10, 'version' => 'Q2_2026'],
    ];

    /** @return list<array<string, int|string>> */
    public function get(string $level, array $parameters = []): array
    {
        $regions = [['reg' => 13, 'prv' => 0, 'mun' => 0, 'bgy' => 0, 'area_name' => 'National Capital Region (NCR)']];
        $provinces = [['reg' => 13, 'prv' => 815, 'mun' => 0, 'bgy' => 0, 'area_name' => 'City of Taguig']];
        $municipalities = [['reg' => 13, 'prv' => 817, 'mun' => 1, 'bgy' => 0, 'area_name' => 'Pateros']];
        if ($level === 'regions') {
            return $regions;
        }
        if ((string) ($parameters['reg'] ?? '') !== '13') {
            return [];
        }
        $records = match ($level) {
            'provinces' => $provinces,
            'municipalities' => $municipalities,
            'barangays' => self::BARANGAYS,
            default => [],
        };

        return array_values(array_filter($records, function (array $record) use ($parameters): bool {
            foreach (['reg', 'prv', 'mun', 'bgy'] as $field) {
                if (isset($parameters[$field]) && (string) $parameters[$field] !== (string) $record[$field]) {
                    return false;
                }
            }

            return true;
        }));
    }
}

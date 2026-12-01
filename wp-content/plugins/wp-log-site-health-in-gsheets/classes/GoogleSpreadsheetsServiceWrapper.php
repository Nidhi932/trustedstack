<?php

namespace WPLogSiteHealthInGSheets;

class GoogleSpreadsheetsServiceWrapper
{

    protected $spreadsheetId;
    protected $service;
    public const BLANK_ROW = [""];
    static $spreadsheetProperties = null;

    public function __construct($spreadsheetId)
    {
        if (empty($spreadsheetId)) {
            throw new \Exception('Spreadsheet Id can not be empty');
        }

        $this->spreadsheetId = $spreadsheetId;

        $sdkClient = GoogleSDKClientBuilder::build([\Google_Service_Sheets::SPREADSHEETS])->client;

        // configure the Sheets Service
        $this->service = new \Google_Service_Sheets($sdkClient);
    }

    public function getSpreadsheetProperties()
    {

        if (static::$spreadsheetProperties === null) {
            $this->setSpreadsheetProperies();
        }
        
        return static::$spreadsheetProperties;
    }

    public function setSpreadsheetProperies()
    {
        $sheetInfo = $this->service->spreadsheets->get($this->spreadsheetId);

        static::$spreadsheetProperties = array_column($sheetInfo['sheets'], 'properties');
    }

    public function sheetExists($sheetName)
    {

        foreach ($this->getSpreadsheetProperties() as $spreadsheetProperty) {
            if ($spreadsheetProperty->title == $sheetName) {
                return true;
            }
        }

        return false;
    }

    public function getSheetIdBySheetName($sheetName)
    {
        foreach ($this->getSpreadsheetProperties() as $spreadsheetProperty) {
            if ($spreadsheetProperty->title == $sheetName) {
                return $spreadsheetProperty->sheetId;
            }
        }

        return '';
    }

    public function createSheet($sheetName)
    {
        $requests = [
            new \Google_Service_Sheets_Request([
          'addSheet' => [
              'properties' => [
                  'title' => $sheetName
                ],
          ]
            ])];

        $batchUpdateRequest = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest([
            'requests' => $requests
        ]);

        $this->service->spreadsheets->batchUpdate($this->spreadsheetId, $batchUpdateRequest);

        $this->setSpreadsheetProperies();

        $batchUpdateRequests = [
            // Set Default Width for Columns
            new \Google_Service_Sheets_Request([
                'updateDimensionProperties' => new \Google_Service_Sheets_UpdateDimensionPropertiesRequest([
                    'range' => new \Google_Service_Sheets_DimensionRange([
                        'sheetId' => $this->getSheetIdBySheetName($sheetName), // 0 means the first sheet, adjust if you have multiple sheets
                        'dimension' => 'COLUMNS',
                        'startIndex' => 0,
                        'endIndex' => 2
                    ]),
                    'properties' => new \Google_Service_Sheets_DimensionProperties([
                        'pixelSize' => 450 // Set width to 150 pixels, adjust as desired
                    ]),
                    'fields' => 'pixelSize'
                ])
            ])
        ];

        $batchUpdateRequest = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest([
            'requests' => $batchUpdateRequests
        ]);

        $this->service->spreadsheets->batchUpdate($this->spreadsheetId, $batchUpdateRequest);
    }

    public function clearSheet($sheetName)
    {
        $sheetId = $this->getSheetIdBySheetName($sheetName);

        if (empty($sheetId)) {
            return;
        }

        $requests = [
            new \Google_Service_Sheets_Request([
          'updateCells' => [
            'range' => [
                'sheetId' => $sheetId,
            ],
            'fields' => '*'
          ]
            ])];

        $batchUpdateRequest = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest([
            'requests' => $requests
        ]);

        $this->service->spreadsheets->batchUpdate($this->spreadsheetId, $batchUpdateRequest);
    }

    public function writeDataInSheet($sheetName, $data = [], $makeHeaderBold = false, $addColorToBlankRows = false)
    {

        $sheetId = $this->getSheetIdBySheetName($sheetName);

        $batchUpdateRequests = [
            // Set Font Family to Proxima Nova.
            new \Google_Service_Sheets_Request([
                'repeatCell' => [
                    'range' => [
                        'sheetId' => $sheetId,
                    ],
                    'cell' => [
                        'userEnteredFormat' => [
                            'textFormat' => [
                                'fontFamily' => 'Proxima Nova'
                            ]
                        ]
                    ],
                    'fields' => 'userEnteredFormat.textFormat.fontFamily'
                ]
                ])
        ];
    
        $valueRange = new \Google_Service_Sheets_ValueRange();
        $valueRange->setValues($data);
        $range = "{$sheetName}"; // the service will detect the last row of this sheet
        $options = ['valueInputOption' => 'RAW'];
        $this->service->spreadsheets_values->append($this->spreadsheetId, $range, $valueRange, $options);

        if ($makeHeaderBold) {
            // Make Header Bold.
            $batchUpdateRequests[] = new \Google_Service_Sheets_Request([
                    'repeatCell' => [
                        'range' => [
                            'sheetId' => $sheetId,
                            'startRowIndex' => 0,  // Start from row 1 (0-indexed)
                            'endRowIndex' => 1,    // End at row 1 (0-indexed)
                        ],
                        'cell' => [
                            'userEnteredFormat' => [
                                'textFormat' => [
                                    'bold' => true
                                ]
                            ]
                        ],
                        'fields' => 'userEnteredFormat.textFormat.bold'
                    ]
            ]);
        }

        if ($addColorToBlankRows) {
            foreach ($data as $index => $row) {
                if ($row !== static::BLANK_ROW) {
                    continue;
                }

                // Change Background color of Blank rows to Pink.
                $batchUpdateRequests[] = new \Google_Service_Sheets_Request([
                    'repeatCell' => [
                        'range' => [
                            'sheetId' => $sheetId,
                            'startRowIndex' => $index,
                            'endRowIndex' => $index+1
                        ],
                        'cell' => [
                            'userEnteredFormat' => [
                                'backgroundColor' => [
                                    'red' => 1.0,
                                    'green' => 0.8,
                                    'blue' => 0.8
                                ]
                            ]
                        ],
                        'fields' => 'userEnteredFormat.backgroundColor'
                    ]
                    ]);
            }

            if (!empty($batchUpdateRequests)) {
                $batchUpdateRequest = new \Google_Service_Sheets_BatchUpdateSpreadsheetRequest([
                    'requests' => $batchUpdateRequests
                ]);
                 $this->service->spreadsheets->batchUpdate($this->spreadsheetId, $batchUpdateRequest);
            }
        }
    }
}

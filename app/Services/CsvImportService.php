<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use League\Csv\Reader;
use League\Csv\Statement;

class CsvImportService
{
    private array $requiredColumns = ['sku', 'name', 'price'];
    private array $optionalColumns = ['description', 'stock_quantity', 'category', 'brand'];
    private array $importResult = [
        'total' => 0,
        'imported' => 0,
        'updated' => 0,
        'invalid' => 0,
        'duplicates' => 0,
        'errors' => []
    ];
    
    private array $seenSkus = [];

    public function importFromFile(string $filePath): array
    {
        // Set execution time limit for large files
        set_time_limit(300); // 5 minutes
        
        $this->importResult = [
            'total' => 0,
            'imported' => 0,
            'updated' => 0,
            'invalid' => 0,
            'duplicates' => 0,
            'errors' => []
        ];
        
        // Reset seen SKUs for new import
        $this->seenSkus = [];

        try {
            // Check if file exists
            if (!file_exists($filePath)) {
                throw new \Exception("File not found: {$filePath}");
            }
            
            \Log::info('CSV Import Service Debug', [
                'file_path' => $filePath,
                'file_size' => filesize($filePath)
            ]);
            
            $csv = Reader::createFromPath($filePath, 'r');
            $csv->setHeaderOffset(0);
            
            $records = Statement::create()->process($csv);
            $this->importResult['total'] = count($records);
            
            \Log::info('CSV Records Count', ['count' => $this->importResult['total']]);
            
            $this->validateHeaders($csv->getHeader());
            
            // Process records in chunks to avoid memory issues
            $chunkSize = 1000; // Process 1000 records at a time
            $recordArray = iterator_to_array($records);
            $chunks = array_chunk($recordArray, $chunkSize);
            
            DB::transaction(function () use ($chunks) {
                foreach ($chunks as $chunkIndex => $chunk) {
                    foreach ($chunk as $index => $record) {
                        $rowNumber = ($chunkIndex * 1000) + $index + 2; // +2 because header is row 1, and we start from 2
                        $this->processRecord($record, $rowNumber);
                    }
                    
                    // Log progress for large imports
                    if (count($chunks) > 1) {
                        \Log::info('CSV Import Progress', [
                            'chunk' => $chunkIndex + 1,
                            'total_chunks' => count($chunks),
                            'progress' => round((($chunkIndex + 1) / count($chunks)) * 100, 2) . '%'
                        ]);
                    }
                }
            });
            
        } catch (\Exception $e) {
            $this->importResult['errors'][] = 'File processing error: ' . $e->getMessage();
            throw $e; // Re-throw the exception for missing columns
        }

        return $this->importResult;
    }

    private function validateHeaders(array $headers): void
    {
        $missingColumns = array_diff($this->requiredColumns, $headers);
        
        if (!empty($missingColumns)) {
            throw new \Exception('Missing required columns: ' . implode(', ', $missingColumns));
        }
    }

    private function processRecord(array $record, int $rowNumber): void
    {
        try {
            // Clean and validate the record
            $cleanedRecord = $this->cleanRecord($record);
            $validation = $this->validateRecord($cleanedRecord);
            
            if ($validation->fails()) {
                $this->importResult['invalid']++;
                $this->importResult['errors'][] = "Row {$rowNumber}: " . implode(', ', $validation->errors()->all());
                return;
            }

            // Check for duplicates within the CSV
            if ($this->isDuplicateInImport($cleanedRecord['sku'])) {
                $this->importResult['duplicates']++;
                $this->importResult['errors'][] = "Row {$rowNumber}: Duplicate SKU '{$cleanedRecord['sku']}' found in import";
                return;
            }

            // Upsert the product
            $this->upsertProduct($cleanedRecord);
            
        } catch (\Exception $e) {
            $this->importResult['invalid']++;
            $this->importResult['errors'][] = "Row {$rowNumber}: " . $e->getMessage();
        }
    }

    private function cleanRecord(array $record): array
    {
        $cleaned = [];
        
        foreach ($record as $key => $value) {
            $cleanedKey = strtolower(trim($key));
            $cleanedValue = trim($value);
            
            // Convert empty strings to null for optional fields
            if (in_array($cleanedKey, $this->optionalColumns) && $cleanedValue === '') {
                $cleanedValue = null;
            }
            
            $cleaned[$cleanedKey] = $cleanedValue;
        }
        
        return $cleaned;
    }

    private function validateRecord(array $record): \Illuminate\Contracts\Validation\Validator
    {
        $rules = [
            'sku' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'stock_quantity' => 'nullable|integer|min:0',
            'category' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:255'
        ];

        return Validator::make($record, $rules);
    }

    private function isDuplicateInImport(string $sku): bool
    {
        if (in_array($sku, $this->seenSkus)) {
            return true;
        }
        
        $this->seenSkus[] = $sku;
        return false;
    }

    private function upsertProduct(array $data): void
    {
        $existingProduct = Product::where('sku', $data['sku'])->first();
        
        $productData = [
            'sku' => $data['sku'],
            'name' => $data['name'],
            'description' => $data['description'] ?? null,
            'price' => $data['price'],
            'stock_quantity' => $data['stock_quantity'] ?? 0,
            'category' => $data['category'] ?? null,
            'brand' => $data['brand'] ?? null,
            'is_active' => true,
            'updated_at' => now(),
            'created_at' => now()
        ];

        if ($existingProduct) {
            // Use update with where clause for better performance
            Product::where('sku', $data['sku'])->update($productData);
            $this->importResult['updated']++;
        } else {
            // Use insert for better performance
            Product::insert($productData);
            $this->importResult['imported']++;
        }
    }

    public function getImportResult(): array
    {
        return $this->importResult;
    }

}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;
use OpenApi\Attributes as OA;

#[OA\Schema(
    schema: 'Item',
    type: 'object',
    properties: [
        new OA\Property(property: 'id', type: 'integer', example: 1),
        new OA\Property(property: 'nama', type: 'string', example: 'Laptop ASUS VivoBook 14'),
        new OA\Property(property: 'harga', type: 'number', format: 'float', example: 7500000),
        new OA\Property(property: 'stok', type: 'integer', example: 15),
        new OA\Property(property: 'kategori', type: 'string', example: 'Elektronik'),
        new OA\Property(property: 'deskripsi', type: 'string', example: 'Laptop ringan dengan prosesor Intel Core i5'),
    ]
)]
#[OA\Schema(
    schema: 'ItemInput',
    type: 'object',
    required: ['nama', 'harga'],
    properties: [
        new OA\Property(property: 'nama', type: 'string', example: 'Laptop ASUS VivoBook 14'),
        new OA\Property(property: 'harga', type: 'number', format: 'float', example: 7500000),
        new OA\Property(property: 'stok', type: 'integer', example: 15),
        new OA\Property(property: 'kategori', type: 'string', example: 'Elektronik'),
        new OA\Property(property: 'deskripsi', type: 'string', example: 'Laptop ringan dengan prosesor Intel Core i5'),
    ]
)]
class ItemController extends Controller
{
    private string $dataPath = 'items.json';

    private function readItems(): array
    {
        if (!Storage::exists($this->dataPath)) {
            Storage::put($this->dataPath, json_encode([]));
        }
        $content = Storage::get($this->dataPath);
        return json_decode($content, true) ?? [];
    }

    private function writeItems(array $items): void
    {
        Storage::put($this->dataPath, json_encode(array_values($items), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
    }

    private function findItemById(array $items, int $id): int|false
    {
        foreach ($items as $index => $item) {
            if ($item['id'] === $id) {
                return $index;
            }
        }
        return false;
    }

    private function generateNewId(array $items): int
    {
        if (empty($items)) return 1;
        return max(array_column($items, 'id')) + 1;
    }

    #[OA\Get(
        path: '/items',
        summary: 'Menampilkan semua item',
        description: 'Mengambil daftar seluruh item yang tersedia di toko',
        tags: ['Items'],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Berhasil mengambil daftar item',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Daftar item berhasil diambil'),
                        new OA\Property(property: 'total', type: 'integer', example: 5),
                        new OA\Property(property: 'data', type: 'array', items: new OA\Items(ref: '#/components/schemas/Item')),
                    ]
                )
            )
        ]
    )]
    public function index(): JsonResponse
    {
        $items = $this->readItems();
        return response()->json([
            'success' => true,
            'message' => 'Daftar item berhasil diambil',
            'total'   => count($items),
            'data'    => $items,
        ], 200);
    }

    #[OA\Get(
        path: '/items/{id}',
        summary: 'Menampilkan item berdasarkan ID',
        description: 'Mengambil detail satu item berdasarkan ID yang diberikan',
        tags: ['Items'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID item', schema: new OA\Schema(type: 'integer', example: 1))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Item ditemukan',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Item berhasil ditemukan'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Item'),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Item tidak ditemukan',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Item dengan ID 99 tidak Ditemukan'),
                    ]
                )
            )
        ]
    )]
    public function show(int $id): JsonResponse
    {
        $items = $this->readItems();
        $index = $this->findItemById($items, $id);

        if ($index === false) {
            return response()->json([
                'success' => false,
                'message' => "Item dengan ID {$id} tidak Ditemukan",
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil ditemukan',
            'data'    => $items[$index],
        ], 200);
    }

    #[OA\Post(
        path: '/items',
        summary: 'Membuat item baru',
        description: 'Menambahkan item baru ke dalam daftar toko',
        tags: ['Items'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/ItemInput')
        ),
        responses: [
            new OA\Response(
                response: 201,
                description: 'Item berhasil dibuat',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Item berhasil ditambahkan'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Item'),
                    ]
                )
            ),
            new OA\Response(
                response: 422,
                description: 'Validasi gagal',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Validasi gagal'),
                        new OA\Property(property: 'errors', type: 'object'),
                    ]
                )
            )
        ]
    )]
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama'      => 'required|string|min:3|max:255',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'sometimes|integer|min:0',
            'kategori'  => 'sometimes|string|max:100',
            'deskripsi' => 'sometimes|string|max:500',
        ], [
            'nama.required'  => 'Nama item wajib diisi.',
            'nama.min'       => 'Nama item minimal 3 karakter.',
            'harga.required' => 'Harga item wajib diisi.',
            'harga.numeric'  => 'Harga harus berupa angka.',
            'harga.min'      => 'Harga tidak boleh negatif.',
            'stok.integer'   => 'Stok harus berupa bilangan bulat.',
            'stok.min'       => 'Stok tidak boleh negatif.',
        ]);

        $items = $this->readItems();

        $newItem = [
            'id'        => $this->generateNewId($items),
            'nama'      => $validated['nama'],
            'harga'     => (float) $validated['harga'],
            'stok'      => $validated['stok'] ?? 0,
            'kategori'  => $validated['kategori'] ?? 'Umum',
            'deskripsi' => $validated['deskripsi'] ?? '',
        ];

        $items[] = $newItem;
        $this->writeItems($items);

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil ditambahkan',
            'data'    => $newItem,
        ], 201);
    }

    #[OA\Put(
        path: '/items/{id}',
        summary: 'Mengedit seluruh data item',
        description: 'Mengganti seluruh data item berdasarkan ID. Semua field wajib diisi.',
        tags: ['Items'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID item', schema: new OA\Schema(type: 'integer', example: 1))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(ref: '#/components/schemas/ItemInput')
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Item berhasil diperbarui',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Item berhasil diperbarui (PUT)'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Item'),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Item tidak ditemukan',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Item dengan ID 99 tidak Ditemukan'),
                    ]
                )
            )
        ]
    )]
    public function update(Request $request, int $id): JsonResponse
    {
        $items = $this->readItems();
        $index = $this->findItemById($items, $id);

        if ($index === false) {
            return response()->json([
                'success' => false,
                'message' => "Item dengan ID {$id} tidak Ditemukan",
            ], 404);
        }

        $validated = $request->validate([
            'nama'      => 'required|string|min:3|max:255',
            'harga'     => 'required|numeric|min:0',
            'stok'      => 'required|integer|min:0',
            'kategori'  => 'required|string|max:100',
            'deskripsi' => 'required|string|max:500',
        ], [
            'nama.required'      => 'Nama item wajib diisi.',
            'harga.required'     => 'Harga item wajib diisi.',
            'stok.required'      => 'Stok wajib diisi pada PUT.',
            'kategori.required'  => 'Kategori wajib diisi pada PUT.',
            'deskripsi.required' => 'Deskripsi wajib diisi pada PUT.',
        ]);

        $items[$index] = [
            'id'        => $id,
            'nama'      => $validated['nama'],
            'harga'     => (float) $validated['harga'],
            'stok'      => (int) $validated['stok'],
            'kategori'  => $validated['kategori'],
            'deskripsi' => $validated['deskripsi'],
        ];

        $this->writeItems($items);

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil diperbarui (PUT)',
            'data'    => $items[$index],
        ], 200);
    }

    #[OA\Patch(
        path: '/items/{id}',
        summary: 'Mengedit sebagian data item',
        description: 'Memperbarui satu atau beberapa field item saja tanpa harus mengirim semua field.',
        tags: ['Items'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID item', schema: new OA\Schema(type: 'integer', example: 1))
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\JsonContent(
                properties: [
                    new OA\Property(property: 'harga', type: 'number', example: 8000000, description: 'Kirim field mana saja yang ingin diubah'),
                ]
            )
        ),
        responses: [
            new OA\Response(
                response: 200,
                description: 'Item berhasil diperbarui sebagian',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Item berhasil diperbarui sebagian (PATCH)'),
                        new OA\Property(property: 'data', ref: '#/components/schemas/Item'),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Item tidak ditemukan',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Item dengan ID 99 tidak Ditemukan'),
                    ]
                )
            )
        ]
    )]
    public function patch(Request $request, int $id): JsonResponse
    {
        $items = $this->readItems();
        $index = $this->findItemById($items, $id);

        if ($index === false) {
            return response()->json([
                'success' => false,
                'message' => "Item dengan ID {$id} tidak Ditemukan",
            ], 404);
        }

        $validated = $request->validate([
            'nama'      => 'sometimes|string|min:3|max:255',
            'harga'     => 'sometimes|numeric|min:0',
            'stok'      => 'sometimes|integer|min:0',
            'kategori'  => 'sometimes|string|max:100',
            'deskripsi' => 'sometimes|string|max:500',
        ]);

        if (empty($validated)) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada field yang dikirim untuk diperbarui.',
            ], 422);
        }

        $items[$index] = array_merge($items[$index], $validated);

        if (isset($validated['harga'])) {
            $items[$index]['harga'] = (float) $validated['harga'];
        }
        if (isset($validated['stok'])) {
            $items[$index]['stok'] = (int) $validated['stok'];
        }

        $this->writeItems($items);

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil diperbarui sebagian (PATCH)',
            'data'    => $items[$index],
        ], 200);
    }

    #[OA\Delete(
        path: '/items/{id}',
        summary: 'Menghapus item',
        description: 'Menghapus item dari daftar berdasarkan ID',
        tags: ['Items'],
        parameters: [
            new OA\Parameter(name: 'id', in: 'path', required: true, description: 'ID item yang ingin dihapus', schema: new OA\Schema(type: 'integer', example: 1))
        ],
        responses: [
            new OA\Response(
                response: 200,
                description: 'Item berhasil dihapus',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: true),
                        new OA\Property(property: 'message', type: 'string', example: 'Item dengan ID 1 berhasil dihapus'),
                        new OA\Property(property: 'deleted_item', ref: '#/components/schemas/Item'),
                    ]
                )
            ),
            new OA\Response(
                response: 404,
                description: 'Item tidak ditemukan',
                content: new OA\JsonContent(
                    properties: [
                        new OA\Property(property: 'success', type: 'boolean', example: false),
                        new OA\Property(property: 'message', type: 'string', example: 'Item dengan ID 99 tidak Ditemukan'),
                    ]
                )
            )
        ]
    )]
    public function destroy(int $id): JsonResponse
    {
        $items = $this->readItems();
        $index = $this->findItemById($items, $id);

        if ($index === false) {
            return response()->json([
                'success' => false,
                'message' => "Item dengan ID {$id} tidak Ditemukan",
            ], 404);
        }

        $deletedItem = $items[$index];
        unset($items[$index]);
        $this->writeItems(array_values($items));

        return response()->json([
            'success'      => true,
            'message'      => "Item dengan ID {$id} berhasil dihapus",
            'deleted_item' => $deletedItem,
        ], 200);
    }
}

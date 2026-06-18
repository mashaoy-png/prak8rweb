<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Services\PegawaiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PegawaiController extends Controller
{
    public function __construct(protected PegawaiService $pegawaiService) {}

    public function index(): JsonResponse
    {
        $pegawais = $this->pegawaiService->getAll();

        return response()->json([
            'success' => true,
            'message' => 'Data pegawai berhasil diambil.',
            'data'    => $pegawais,
        ], 200);
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $pegawai = $this->pegawaiService->create($request->all());

            return response()->json([
                'success' => true,
                'message' => 'Pegawai berhasil ditambahkan.',
                'data'    => $pegawai,
            ], 201);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $e->errors(),
            ], 422);
        }
    }

    public function show(int $id): JsonResponse
    {
        try {
            $pegawai = $this->pegawaiService->getById($id);

            return response()->json([
                'success' => true,
                'message' => 'Data pegawai ditemukan.',
                'data'    => $pegawai,
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException) {
            return response()->json([
                'success' => false,
                'message' => 'Pegawai tidak ditemukan.',
            ], 404);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $pegawai = $this->pegawaiService->update($id, $request->all());

            return response()->json([
                'success' => true,
                'message' => 'Pegawai berhasil diperbarui.',
                'data'    => $pegawai,
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException) {
            return response()->json([
                'success' => false,
                'message' => 'Pegawai tidak ditemukan.',
            ], 404);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal.',
                'errors'  => $e->errors(),
            ], 422);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->pegawaiService->delete($id);

            return response()->json([
                'success' => true,
                'message' => 'Pegawai berhasil dihapus.',
            ], 200);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException) {
            return response()->json([
                'success' => false,
                'message' => 'Pegawai tidak ditemukan.',
            ], 404);
        }
    }
}
<?php

declare(strict_types=1);

namespace school_app\modules\schools;

use school_app\core\Request;
use school_app\core\Response;

class SchoolsController
{
    public function index(): void
    {
        $schools = School::all();
        $user = Auth::user();
        require __DIR__ . '/views/index.php';
    }

    public function create(array $data): void
    {
        if (!Auth::hasRole('System Admin')) {
            throw new \RuntimeException('Access denied: requires System Admin');
        }

        $result = School::create([
            'name'        => $data['name'] ?? '',
            'address'     => $data['address'] ?? '',
            'phone'       => $data['phone'] ?? '',
            'email'       => $data['email'] ?? '',
        ]);

        echo json_encode([
            'status' => 'success',
            'school_id' => $result,
            'message' => 'School created successfully'
        ]);
    }

    public function edit(int $id): void
    {
        $school = School::find($id);
        if (!$school) {
            header("HTTP/1.1 404 Not Found");
            echo "<h1>404 Not Found</h1>";
            echo "<p>School not found.</p>";
            exit;
        }
        require __DIR__ . '/views/edit.php';
    }

    public function update(int $id, array $data): void
    {
        if (!Auth::hasRole('System Admin')) {
            throw new \RuntimeException('Access denied: requires System Admin');
        }

        $result = School::update($id, [
            'name'        => $data['name'] ?? '',
            'address'     => $data['address'] ?? '',
            'phone'       => $data['phone'] ?? '',
            'email'       => $data['email'] ?? '',
        ]);

        echo json_encode([
            'status' => 'success',
            'message' => $result ? 'School updated' : 'School not updated'
        ]);
    }

    public function delete(int $id): void
    {
        if (!Auth::hasRole('System Admin')) {
            throw new \RuntimeException('Access denied: requires System Admin');
        }

        $result = School::delete($id);
        echo json_encode([
            'status' => $result ? 'success' : 'error',
            'message' => $result ? 'School deleted' : 'School not found'
        ]);
    }
}
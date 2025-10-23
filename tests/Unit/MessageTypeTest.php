<?php

namespace Tests\Unit;

use App\Enums\MessageType;
use PHPUnit\Framework\TestCase;

class MessageTypeTest extends TestCase
{
    public function test_created_message()
    {
        $message = MessageType::CREATED->message('user');
        $this->assertEquals('Berhasil menambahkan user.', $message);
    }

    public function test_updated_message()
    {
        $message = MessageType::UPDATED->message('profile');
        $this->assertEquals('Berhasil memperbarui profile.', $message);
    }

    public function test_deleted_message()
    {
        $message = MessageType::DELETED->message('data');
        $this->assertEquals('Berhasil menghapus data.', $message);
    }

    public function test_error_message_without_specific_error()
    {
        $message = MessageType::ERROR->message('operation');
        $this->assertEquals('Terjadi kesalahan, silahkan coba lagi nanti. operation.', $message);
    }

    public function test_error_message_with_specific_error()
    {
        $message = MessageType::ERROR->message('operation', 'Database connection failed');
        $this->assertEquals('Terjadi kesalahan, silahkan coba lagi nanti. Database connection failed', $message);
    }
}
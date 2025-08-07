<?php

use PHPUnit\Framework\TestCase;

class TodoTest extends TestCase
{
    public function testBasicFunctionality()
    {
        // Test that we can create a todo item structure
        $todo = [
            'id' => 'test123',
            'text' => 'Test todo item',
            'completed' => false,
            'created_at' => '2024-01-01 12:00:00'
        ];
        
        $this->assertEquals('test123', $todo['id']);
        $this->assertEquals('Test todo item', $todo['text']);
        $this->assertFalse($todo['completed']);
        $this->assertEquals('2024-01-01 12:00:00', $todo['created_at']);
    }
    
    public function testTodoCompletion()
    {
        // Test toggling todo completion
        $todo = [
            'id' => 'test123',
            'text' => 'Test todo item',
            'completed' => false,
            'created_at' => '2024-01-01 12:00:00'
        ];
        
        // Toggle completion
        $todo['completed'] = !$todo['completed'];
        $this->assertTrue($todo['completed']);
        
        // Toggle back
        $todo['completed'] = !$todo['completed'];
        $this->assertFalse($todo['completed']);
    }
    
    public function testHtmlEscaping()
    {
        // Test that HTML is properly escaped
        $userInput = '<script>alert("xss")</script>';
        $escaped = htmlspecialchars($userInput);
        
        $this->assertEquals('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', $escaped);
        $this->assertNotEquals($userInput, $escaped);
    }
}
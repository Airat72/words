<?php
use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/reverse.php';

final class ReverseWordTest extends TestCase {
    public function testBasicWords(): void {
        $this->assertEquals('Tac', reverseWordPreserveFormat('Cat'));
        $this->assertEquals('Ьшым', reverseWordPreserveFormat('Мышь'));
        $this->assertEquals('tnAhPele', reverseWordPreserveFormat('elEpHant'));
    }

    public function testPunctuation(): void {
        $this->assertEquals("tac,", reverseWordPreserveFormat("cat,"));
        $this->assertEquals("Амиз:", reverseWordPreserveFormat("Зима:"));
        $this->assertEquals("si 'dloc' won", reverseWordPreserveFormat("is 'cold' now"));
        $this->assertEquals('отэ «Кат» "отсорп"', reverseWordPreserveFormat('это «Так» "просто"'));
    }

    public function testCompoundWords(): void {
        $this->assertEquals('driht-trap', reverseWordPreserveFormat('third-part'));
        $this->assertEquals("nac`t", reverseWordPreserveFormat("can`t"));
    }
}
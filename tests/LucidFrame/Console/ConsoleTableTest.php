<?php

namespace LucidFrameTest\LucidFrame\Console;

use LucidFrame\Console\ConsoleTable;
use PHPUnit\Framework\TestCase;

class ConsoleTableTest extends TestCase
{
    public function testBorderedTableDefault()
    {
        $output = implode(PHP_EOL, array(
            '+----------+------+',
            '| Language | Year |',
            '+----------+------+',
            '| PHP      | 1994 |',
            '| C++      | 1983 |',
            '| C        | 1970 |',
            '+----------+------+',
        ));

        $table = new ConsoleTable();
        $table
            ->addHeader('Language')
            ->addHeader('Year')
            ->addRow()
                ->addColumn('PHP')
                ->addColumn(1994)
            ->addRow()
                ->addColumn('C++')
                ->addColumn(1983)
            ->addRow()
                ->addColumn('C')
                ->addColumn(1970);

        $this->assertEquals(trim($output), trim($table->getTable()));
    }

    public function testBorderedTableWithHorizontalLines()
    {
        $output = implode(PHP_EOL, array(
            '+----------+------+',
            '| Language | Year |',
            '+----------+------+',
            '| PHP      | 1994 |',
            '+----------+------+',
            '| C++      | 1983 |',
            '+----------+------+',
            '| C        | 1970 |',
            '+----------+------+',
        ));

        $table = new ConsoleTable();
        $table
            ->setHeaders(array('Language', 'Year'))
            ->addRow(array('PHP', 1994))
            ->addBorderLine()
            ->addRow(array('C++', 1983))
            ->addBorderLine()
            ->addRow(array('C', 1970));

        $this->assertEquals(trim($output), trim($table->getTable()));
    }

    public function testBorderedTableWithHorizontalLinesUsingShowAllBorders()
    {
        $output = implode(PHP_EOL, array(
            '+----------+------+',
            '| Language | Year |',
            '+----------+------+',
            '| PHP      | 1994 |',
            '+----------+------+',
            '| C++      | 1983 |',
            '+----------+------+',
            '| C        | 1970 |',
            '+----------+------+',
        ));

        $table = new ConsoleTable();
        $table
            ->setHeaders(array('Language', 'Year'))
            ->addRow(array('PHP', 1994))
            ->addRow(array('C++', 1983))
            ->addRow(array('C', 1970))
            ->showAllBorders();

        $this->assertEquals(trim($output), trim($table->getTable()));
    }

    public function testBorderedTableWithPaddingWidth2()
    {
        $output = implode(PHP_EOL, array(
            '+------------+--------+',
            '|  Language  |  Year  |',
            '+------------+--------+',
            '|  PHP       |  1994  |',
            '|  C++       |  1983  |',
            '|  C         |  1970  |',
            '+------------+--------+',
        ));

        $table = new ConsoleTable();
        $table
            ->setHeaders(array('Language', 'Year'))
            ->addRow(array('PHP', 1994))
            ->addRow(array('C++', 1983))
            ->addRow(array('C', 1970))
            ->setPadding(2);

        $this->assertEquals(trim($output), trim($table->getTable()));
    }

    public function testBorderedTableWithLeftMarginWidth4()
    {
        $output = implode(PHP_EOL, array(
            '    +----------+------+',
            '    | Language | Year |',
            '    +----------+------+',
            '    | PHP      | 1994 |',
            '    | C++      | 1983 |',
            '    | C        | 1970 |',
            '    +----------+------+',
        ));

        $table = new ConsoleTable();
        $table
            ->setHeaders(array('Language', 'Year'))
            ->addRow(array('PHP', 1994))
            ->addRow(array('C++', 1983))
            ->addRow(array('C', 1970))
            ->setIndent(4);

        $this->assertEquals(trim($output), trim($table->getTable()));
    }

    public function testNonBorderedTableWithHeader()
    {
        $output = implode(PHP_EOL, array(
            ' Language  Year ',
            '----------------',
            ' PHP       1994 ',
            ' C++       1983 ',
            ' C         1970 ',
        ));

        $table = new ConsoleTable();
        $table
            ->setHeaders(array('Language', 'Year'))
            ->addRow(array('PHP', 1994))
            ->addRow(array('C++', 1983))
            ->addRow(array('C', 1970))
            ->hideBorder();

        $this->assertEquals(trim($output), trim($table->getTable()));
    }

    public function testNonBorderedTableWithoutHeader()
    {
        $output = implode(PHP_EOL, array(
            ' PHP  1994 ',
            ' C++  1983 ',
            ' C    1970 ',
        ));

        $table = new ConsoleTable();
        $table
            ->addRow(array('PHP', 1994))
            ->addRow(array('C++', 1983))
            ->addRow(array('C', 1970))
            ->hideBorder();

        $this->assertEquals(trim($output), trim($table->getTable()));
    }

    public function testTableWithHeaderAlignment()
    {
        $output = implode(PHP_EOL, array(
            '+---+---------------------+------+',
            '| A |                   B | C    |',
            '+---+---------------------+------+',
            '| X |               Hello | Nice |',
            '| Y | Hello, how are you? |   OK |',
            '+---+---------------------+------+',
        ));

        $table = new ConsoleTable();
        $table
            ->addHeader('A')
            ->addHeader('B', ConsoleTable::ALIGN_RIGHT)
            ->addHeader('C')
            ->addRow()
                ->addColumn('X')
                ->addColumn('Hello', null, null, ConsoleTable::ALIGN_RIGHT)
                ->addColumn('Nice')
            ->addRow()
                ->addColumn('Y')
                ->addColumn('Hello, how are you?')
                ->addColumn('OK', null, null, ConsoleTable::ALIGN_RIGHT);


        $this->assertEquals(trim($output), trim($table->getTable()));
    }

    public function testBorderedTableWithHeaderAndFooter()
    {
        $output = implode(PHP_EOL, array(
            '+-------+-----+',
            '| Name  | Age |',
            '+-------+-----+',
            '| John  |  25 |',
            '| Jane  |  23 |',
            '+-------+-----+',
            '| Total |  48 |',
            '+-------+-----+',
        ));

        $table = new ConsoleTable();
        $table
            ->addHeader('Name')
            ->addHeader('Age')
            ->addRow()
                ->addColumn('John')
                ->addColumn(25, null, null, ConsoleTable::ALIGN_RIGHT)
            ->addRow()
                ->addColumn('Jane')
                ->addColumn(23, null, null, ConsoleTable::ALIGN_RIGHT)
            ->addFooter('Total')
            ->addFooter('48', ConsoleTable::ALIGN_RIGHT);

        $this->assertEquals(trim($output), trim($table->getTable()));
    }

    public function testNonBorderedTableWithHeaderAndFooter()
    {
        $output = implode(PHP_EOL, array(
            ' Name   Age ',
            '------------',
            ' John   25  ',
            ' Jane   23  ',
            '------------',
            ' Total  48  ',
        ));

        $table = new ConsoleTable();
        $table
            ->setHeaders(array('Name', 'Age'))
            ->addRow(array('John', 25))
            ->addRow(array('Jane', 23))
            ->setFooters(array('Total', 48))
            ->hideBorder();

        $this->assertEquals(trim($output), trim($table->getTable()));
    }

    public function testWithHeaderUsingKeys()
    {
        $output = implode(PHP_EOL, array(
            '+------+-----+',
            '| Name | Age |',
            '+------+-----+',
            '| John | 25  |',
            '+------+-----+',
        ));

        $table = new ConsoleTable();
        $table
            ->setHeaders(array('name' => 'Name', 'age' => 'Age'))
            ->addRow(array('John', '25'));

        $this->assertEquals(trim($output), trim($table->getTable()));
    }

    public function testWithRowUsingKeys()
    {
        $output = implode(PHP_EOL, array(
            '+------+-----+',
            '| Name | Age |',
            '+------+-----+',
            '| John | 25  |',
            '+------+-----+',
        ));

        $table = new ConsoleTable();
        $table
            ->setHeaders(array('Name', 'Age'))
            ->addRow(array('name' => 'John', 'age' => 25));

        $this->assertEquals(trim($output), trim($table->getTable()));
    }

    public function testHeaderAndRowInDifferentOrder()
    {
        $output = implode(PHP_EOL, array(
            '+----------+------+',
            '| Language | Year |',
            '+----------+------+',
            '| PHP      | 1994 |',
            '| C++      | 1983 |',
            '| C        | 1970 |',
            '+----------+------+',
        ));

        $table = new ConsoleTable();
        $table
            ->addRow(array('PHP', 1994))
            ->addRow(array('C++', 1983))
            ->addRow(array('C', 1970))
            ->setHeaders(array('Language', 'Year'));

        $this->assertEquals(trim($output), trim($table->getTable()));
    }

    public function testShiftJisPaddingPreservesTheOriginalBytes()
    {
        // Half-width katakana. C2 B7 is also a single UTF-8 character, C2 B7 B6 is not valid UTF-8.
        $two = "\xC2\xB7";
        $three = "\xC2\xB7\xB6";
        $encoding = mb_internal_encoding();
        $table = new ConsoleTable();
        $table->setEncoding('SJIS')
            ->addHeader('ABC')
            ->addRow(array($two))
            ->addRow(array($three));

        $expected = implode(PHP_EOL, array(
            '+-----+',
            '| ABC |',
            '+-----+',
            "| $two  |",
            "| $three |",
            '+-----+',
        )) . PHP_EOL;

        $first = $table->getTable();
        $this->assertSame($expected, $first);
        $this->assertSame($first, $table->getTable());
        $this->assertSame($encoding, mb_internal_encoding());
    }

    public function testShiftJisColumnWidthsAndAlignment()
    {
        $day = mb_convert_encoding('日', 'SJIS', 'UTF-8');
        $japan = mb_convert_encoding('日本', 'SJIS', 'UTF-8');
        $red = "\033[31m" . $day . "\033[0m";
        $table = new ConsoleTable();
        $table->setEncoding('Shift-JIS')
            ->addHeader($day)
            ->addHeader('ID', ConsoleTable::ALIGN_RIGHT)
            ->setColumnAlign(1, ConsoleTable::ALIGN_RIGHT)
            ->addRow(array($japan, 'X'))
            ->addRow(array($red, 'A' . $day . 'B'))
            ->addFooter('A')
            ->addFooter($red, ConsoleTable::ALIGN_RIGHT);

        $expected = implode(PHP_EOL, array(
            '+------+------+',
            "| $day   |   ID |",
            '+------+------+',
            "| $japan |    X |",
            "| $red   | A{$day}B |",
            '+------+------+',
            "| A    |   $red |",
            '+------+------+',
        )) . PHP_EOL;

        $this->assertSame($expected, $table->getTable());
    }

    public function testChangingEncodingRecalculatesEmojiWidths()
    {
        // C2 A9 is a copyright sign in UTF-8 and two half-width characters in Shift-JIS.
        $table = new ConsoleTable();
        $table->addHeader('AA')->addRow(array("\xC2\xA9"));
        $utf8 = $table->getTable();

        $expected = implode(PHP_EOL, array(
            '+----+',
            '| AA |',
            '+----+',
            "| \xC2\xA9 |",
            '+----+',
        )) . PHP_EOL;
        foreach (array('SJIS', 'Shift_JIS', 'sjis-win') as $encoding) {
            $this->assertSame($expected, $table->setEncoding($encoding)->getTable());
            $this->assertSame($utf8, $table->setEncoding('utf8')->getTable());
        }
    }

    public function testInvalidEncodingLeavesThePreviousSettingIntact()
    {
        $table = new ConsoleTable();
        $table->setEncoding('SJIS')->addRow(array("\xC2\xB7", '&amp;'));
        $expected = $table->getTable();

        $invalid = array(
            'unknown-encoding', 'UTF-16', "SJIS\0bad", '', null,
            'HTML-ENTITIES', 'hTmL', '7bit', '8BIT', 'binary',
            'BASE64', 'UUENCODE', 'x-uuencode', 'Quoted-Printable', 'qprint',
            'pass', 'none', 'auto', 'unknown',
        );
        foreach ($invalid as $encoding) {
            try {
                $table->setEncoding($encoding);
                $this->fail('Expected rejection of ' . var_export($encoding, true));
            } catch (\InvalidArgumentException $e) {
                $this->assertSame($expected, $table->getTable());
            }
        }
    }
}

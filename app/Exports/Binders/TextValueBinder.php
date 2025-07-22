namespace App\Exports\Binders;

use PhpOffice\PhpSpreadsheet\Cell\Cell;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\Cell\DefaultValueBinder;

class TextValueBinder extends DefaultValueBinder
{
    public function bindValue(Cell $cell, $value)
    {
        // Convert account numbers, phone numbers, and other numeric-looking values to text
        if (is_numeric($value) && strlen((string)$value) > 6) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        // If it starts with a plus (+), treat as string
        if (is_string($value) && str_starts_with($value, '+')) {
            $cell->setValueExplicit($value, DataType::TYPE_STRING);
            return true;
        }

        return parent::bindValue($cell, $value);
    }

}

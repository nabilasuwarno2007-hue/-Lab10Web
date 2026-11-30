<?php
class Form
{
    private $fields = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    public function addField($name, $label, $type = "text", $options = [], $required = false, $defaultValue = "")
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date"];

        if (!in_array($type, $allowed, true)) {
            $type = "text";
        }

        $this->fields[] = [
            "name" => $name,
            "label" => $label,
            "type" => $type,
            "options" => $options,
            "required" => $required,
            "defaultValue" => $defaultValue,
        ];
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';
        echo '<table>';

        foreach ($this->fields as $field) {
            $name = $this->e($field["name"]);

            echo '<tr><td><label>' . $this->e($field["label"])
                . '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                     echo '<textarea name="' . $name . '" rows="4"'
                         . ($field["required"] ? ' required' : '') . '>'
                         . $this->e($field["defaultValue"]) . '</textarea>';
                     break;

                case "select":
                   echo '<select name="' . $name . '"'
                        . ($field["required"] ? ' required' : '') . '>';
                    foreach ($field["options"] as $v => $label) {
                      echo '<option value="' . $this->e($v) . '"'
                             . ((string)$v === (string)$field["defaultValue"] ? ' selected' : '') . '>'
                             . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                       echo '<label><input type="radio" name="' . $name
                            . '" value="' . $this->e($v) . '"'
                            . ($field["required"] ? ' required' : '') . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    foreach ($field["options"] as $v => $label) {
                       echo '<label><input type="checkbox" name="' . $name
                            . '[]" value="' . $this->e($v) . '"'
                            . ($field["required"] ? ' required' : '') . '> '
                            . $this->e($label) . '</label> ';
                    }
                    break;

               case "password":
                    echo '<input type="password" name="' . $name . '"'
                         . ($field["required"] ? ' required' : '') . '>';
                    break;
                
                case "date":
                    echo '<input type="date" name="' . $name . '"'
                    . ($field["required"] ? ' required' : '') . '>';
                     break;
                default:
             echo '<input type="text" name="' . $name . '"'
                        . ($field["required"] ? ' required' : '') . '>';
            }

            echo '</td></tr>';
        }

        echo '<tr><td colspan="2"><button type="submit">'
            . $this->e($this->submit) . '</button></td></tr>';

        echo '</table></form>';
    }
}
?>

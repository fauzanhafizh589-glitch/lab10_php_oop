<?php
class Form
{
    private $fields = [];
    private $errors = [];
    private $action;
    private $submit;

    public function __construct($action = "", $submit = "Submit Form")
    {
        $this->action = $action;
        $this->submit = $submit;
    }

    /**
     * $attrs: ["required" => true, "value" => "...", "placeholder" => "..."]
     * Untuk checkbox, "value" berupa array nilai yang dicentang.
     */
    public function addField($name, $label, $type = "text", $options = [], $attrs = [])
    {
        $allowed = ["text", "textarea", "select", "radio", "checkbox", "password", "date", "email", "hidden"];
        if (!in_array($type, $allowed, true)) $type = "text";
        $this->fields[] = [
            "name" => $name, "label" => $label,
            "type" => $type, "options" => $options, "attrs" => $attrs
        ];
    }

    public function setErrors(array $errors)
    {
        $this->errors = $errors;
    }

    private function e($value)
    {
        return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
    }

    private function extra($attrs)
    {
        $s = "";
        if (!empty($attrs["required"]))    $s .= " required";
        if (!empty($attrs["placeholder"])) $s .= ' placeholder="' . $this->e($attrs["placeholder"]) . '"';
        return $s;
    }

    public function displayForm()
    {
        echo '<form action="' . $this->e($this->action) . '" method="POST">';

        foreach ($this->fields as $f) {
            if ($f["type"] === "hidden") {
                echo '<input type="hidden" name="' . $this->e($f["name"])
                   . '" value="' . $this->e($f["attrs"]["value"] ?? "") . '">';
            }
        }

        echo '<table>';
        foreach ($this->fields as $field) {
            if ($field["type"] === "hidden") continue;

            $name  = $this->e($field["name"]);
            $attrs = $field["attrs"];
            $value = $attrs["value"] ?? "";
            $extra = $this->extra($attrs);

            echo '<tr><td><label>' . $this->e($field["label"]);
            if (!empty($attrs["required"])) echo ' *';
            echo '</label></td><td>';

            switch ($field["type"]) {
                case "textarea":
                    echo '<textarea name="' . $name . '" rows="5"' . $extra . '>'
                       . $this->e($value) . '</textarea>';
                    break;

                case "select":
                    echo '<select name="' . $name . '"' . $extra . '>';
                    foreach ($field["options"] as $v => $label) {
                        $sel = ((string)$v === (string)$value) ? " selected" : "";
                        echo '<option value="' . $this->e($v) . '"' . $sel . '>'
                           . $this->e($label) . '</option>';
                    }
                    echo '</select>';
                    break;

                case "radio":
                    foreach ($field["options"] as $v => $label) {
                        $chk = ((string)$v === (string)$value) ? " checked" : "";
                        echo '<label><input type="radio" name="' . $name
                           . '" value="' . $this->e($v) . '"' . $chk . '> '
                           . $this->e($label) . '</label> ';
                    }
                    break;

                case "checkbox":
                    $checked = is_array($value) ? array_map('strval', $value) : [];
                    foreach ($field["options"] as $v => $label) {
                        $chk = in_array((string)$v, $checked, true) ? " checked" : "";
                        echo '<label><input type="checkbox" name="' . $name
                           . '[]" value="' . $this->e($v) . '"' . $chk . '> '
                           . $this->e($label) . '</label> ';
                    }
                    break;

                case "password":
                    echo '<input type="password" name="' . $name . '"' . $extra . '>';
                    break;

                case "date":
                    echo '<input type="date" name="' . $name . '" value="' . $this->e($value) . '"' . $extra . '>';
                    break;

                case "email":
                    echo '<input type="email" name="' . $name . '" value="' . $this->e($value) . '"' . $extra . '>';
                    break;

                default:
                    echo '<input type="text" name="' . $name . '" value="' . $this->e($value) . '"' . $extra . '>';
            }

            if (!empty($this->errors[$field["name"]])) {
                echo '<br><small class="error">' . $this->e($this->errors[$field["name"]]) . '</small>';
            }
            echo '</td></tr>';
        }
        echo '<tr><td colspan="2"><button type="submit">' . $this->e($this->submit) . '</button></td></tr>';
        echo '</table></form>';
    }
}

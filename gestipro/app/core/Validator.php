<?php
class Validator {
    private $errors = [];

    public function validate($data, $rules) {
        $this->errors = [];

        foreach ($rules as $field => $ruleSet) {
            $rulesArray = explode('|', $ruleSet);
            $value = $data[$field] ?? null;

            foreach ($rulesArray as $rule) {
                $ruleParts = explode(':', $rule);
                $ruleName = $ruleParts[0];
                $ruleParam = $ruleParts[1] ?? null;

                if (!$this->validateRule($field, $value, $ruleName, $ruleParam)) {
                    break; // Stop validation for this field on first error
                }
            }
        }

        return empty($this->errors);
    }

    public function getErrors() {
        return $this->errors;
    }

    public function getError($field) {
        return $this->errors[$field] ?? null;
    }

    private function validateRule($field, $value, $rule, $param = null) {
        switch ($rule) {
            case 'required':
                if (empty($value) && $value !== '0') {
                    $this->errors[$field] = "El campo $field es requerido";
                    return false;
                }
                break;

            case 'email':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                    $this->errors[$field] = "El campo $field debe ser un email válido";
                    return false;
                }
                break;

            case 'min':
                if (!empty($value) && strlen($value) < $param) {
                    $this->errors[$field] = "El campo $field debe tener al menos $param caracteres";
                    return false;
                }
                break;

            case 'max':
                if (!empty($value) && strlen($value) > $param) {
                    $this->errors[$field] = "El campo $field no puede tener más de $param caracteres";
                    return false;
                }
                break;

            case 'numeric':
                if (!empty($value) && !is_numeric($value)) {
                    $this->errors[$field] = "El campo $field debe ser numérico";
                    return false;
                }
                break;

            case 'integer':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_INT)) {
                    $this->errors[$field] = "El campo $field debe ser un número entero";
                    return false;
                }
                break;

            case 'float':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_FLOAT)) {
                    $this->errors[$field] = "El campo $field debe ser un número decimal";
                    return false;
                }
                break;

            case 'date':
                if (!empty($value) && !strtotime($value)) {
                    $this->errors[$field] = "El campo $field debe ser una fecha válida";
                    return false;
                }
                break;

            case 'url':
                if (!empty($value) && !filter_var($value, FILTER_VALIDATE_URL)) {
                    $this->errors[$field] = "El campo $field debe ser una URL válida";
                    return false;
                }
                break;

            case 'in':
                $allowedValues = explode(',', $param);
                if (!empty($value) && !in_array($value, $allowedValues)) {
                    $this->errors[$field] = "El campo $field debe ser uno de: " . implode(', ', $allowedValues);
                    return false;
                }
                break;

            case 'unique':
                // This would require database connection - simplified version
                // In real implementation, you'd check against database
                break;

            case 'confirmed':
                $confirmationField = $field . '_confirmation';
                if (!empty($value) && (!isset($data[$confirmationField]) || $value !== $data[$confirmationField])) {
                    $this->errors[$field] = "La confirmación del campo $field no coincide";
                    return false;
                }
                break;
        }

        return true;
    }

    // Static helper methods
    public static function isEmail($email) {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    public static function isUrl($url) {
        return filter_var($url, FILTER_VALIDATE_URL) !== false;
    }

    public static function isDate($date, $format = 'Y-m-d') {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    public static function isInteger($value) {
        return filter_var($value, FILTER_VALIDATE_INT) !== false;
    }

    public static function isFloat($value) {
        return filter_var($value, FILTER_VALIDATE_FLOAT) !== false;
    }

    public static function isInRange($value, $min, $max) {
        return $value >= $min && $value <= $max;
    }

    public static function hasLength($value, $min = null, $max = null) {
        $length = strlen($value);
        
        if ($min !== null && $length < $min) return false;
        if ($max !== null && $length > $max) return false;
        
        return true;
    }
}
?>
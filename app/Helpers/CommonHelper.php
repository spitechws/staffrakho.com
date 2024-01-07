<?php


function formValue($model, $field_name)
{
    $value = '';
    if (!empty(old($field_name)))
    {
        $value = old($field_name);
    }
    elseif (!empty($model->$field_name))
    {
        $value = $model->$field_name;
    }
    return $value;
}


function formError($errors, $field_name)
{
    if ($errors->has($field_name))
    {
        echo '<div style="color:red">
        <p class="mb-0">' . $errors->first($field_name) . '</p>
            </div>';
    }
}


function formDropdown($name, array $aOptions, $selected_value, $htmlOptions = [])
{
    $htmlOptions['id'] = $name;
    $htmlOptions['name'] = $name;
    $htmlOptions['class'] = empty($htmlOptions['class']) ? 'form-select' : $htmlOptions['class'];
    $attribute = '';
    foreach ($htmlOptions as $property => $value)
    {
        $attribute .= $property . '="' . $value . '" ';
    }

    $html = '<select ' . $attribute . '>';
    foreach ($aOptions as $key => $value)
    {
        $selected = ($key == $selected_value) ? 'selected' : '';
        $html .= '<option value="' . $key . '"  ' . $selected . '>' . $value . '</option>';
    }
    $html .= '</select>';
    return $html;
}

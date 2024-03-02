<?php

use App\Models\Company;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;

function isEmployer()
{
    return Auth::check() && Auth::user()->user_type === USER_TYPE_EMPLOYER;
}

function isJobSeeker()
{
    return Auth::check() && Auth::user()->user_type === USER_TYPE_SEEKER;
}

function isAdmin()
{
    return Auth::check() && Auth::user()->user_type === USER_TYPE_ADMIN;
}

function isCompanyOwner($company_id)
{
    if (isEmployer()) {
        $user = User::with(['company'])->where(['id' => Auth::user()->id])->first();       
        return $user->company->id == $company_id;
    } else {
        return false;
    }
}

function getTime($time)
{
    return date("h:i A", strtotime($time));
}

function address($model, $fullAddress = false)
{
    $addr = [];
    if ($fullAddress) {
        array_push($addr, $model->address);
        array_push($addr, 'Pin-' . $model->zip);
    }
    array_push($addr, $model->city->city_name);
    array_push($addr, $model->city->state->state_name);
    echo implode(', ', $addr);
}


function setRoleCookie($role)
{
    setcookie(COOKIE_USER_ROLE, $role, time() + 24 * 3600, '/');
}

function formValue($model, $field_name)
{
    $value = '';
    if (!empty(old($field_name))) {
        $value = old($field_name);
    } elseif (!empty($model->$field_name)) {
        $value = $model->$field_name;
    }

    return $value;
}

function formMessage($key, $type = 'success')
{
    if (Session::has($key)) {
        $html = '<div class="alert alert-' . $type . ' mt-3 alert-dismissible fade show" role="alert">';
        $html .=  Session::get($key);
        $html .= '<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>';
        $html .= '</div>';
        echo $html;
        Session::forget($key);
    }
}

function formError($errors, $field_name = null)
{
    $html = '';
    if (!empty($field_name) && $errors->has($field_name)) {
        $html .= '<p class="mb-0">' . $errors->first($field_name) . '</p>';
    } else {
        if ($errors->any()) {
            foreach ($errors->all() as $error) {
                $html .= '<p>' . $error . '</p>';
            }
        }
    }
    if (!empty($html)) {
        echo '<div style="color:red">' . $html . '</div>';
    }
}

function formDropdown($name, array $aOptions, $selected_value, $htmlOptions = [])
{
    $htmlOptions['id'] = $name;
    $htmlOptions['name'] = $name;
    $htmlOptions['class'] = empty($htmlOptions['class']) ? 'form-select' : $htmlOptions['class'];
    $attribute = '';
    foreach ($htmlOptions as $property => $value) {
        $attribute .= $property . '="' . $value . '" ';
    }

    $html = '<select ' . $attribute . '>';
    foreach ($aOptions as $key => $value) {
        $selected = ($key == $selected_value) ? 'selected' : '';
        $html .= '<option value="' . $key . '"  ' . $selected . '>' . $value . '</option>';
    }
    $html .= '</select>';

    return $html;
}

function uploadMedia($file, $dir = '', $old_file_storage_path = '')
{
    $extenstion = $file->getClientOriginalExtension();
    $filename = time() . '.' . $extenstion;
    $upload_dir = env('UPLOAD_DIR') . '/' . $dir;
    $upload_path = public_path($upload_dir);
    if (!empty($old_file_storage_path)) {
        deleteMedia($old_file_storage_path);
    }
    $file->move($upload_path, $filename);

    return $upload_dir . '/' . $filename;
}

function deleteMedia($uploads_file_path)
{
    $file_path = public_path($uploads_file_path);
    if (file_exists($file_path) && !is_dir($file_path)) {
        File::delete($file_path);
    }
}



/**
 * Method showImage
 *
 *
 * @return void
 */
function showImage(string $img_name = null, array $attributes = [], bool $is_responsive = false, $show_path = 0)
{
    $noImage = 'common/images/no-image.jpg';
    $attr = '';
    if ($img_name) {
        $file_path = public_path($img_name);
        if ($show_path) {
            echo $file_path;
        }
        if (!file_exists($file_path) || is_dir($file_path)) {
            $src = url($noImage);
        } else {
            $src = uploadedFileUrl($img_name);
        }
    } else {
        $src = url($noImage);
    }

    if (is_array($attributes)) {
        if (empty($attributes['class'])) {
            $attributes['class'] = 'thumbnail';
        }
        if (!$is_responsive) {
            if (empty($attributes['width'])) {
                $attributes['width'] = '100';
            }
            if (empty($attributes['height'])) {
                $attributes['height'] = '100';
            }
        }

        foreach ($attributes as $prop => $value) {
            $attr .= $prop . '="' . $value . '"';
        }
    }
    $html = '<img src="' . $src . '"  ' . $attr . '/>';

    echo $html;
}


function download($filePath)
{
    echo url('/download/?file=' . $filePath);
}

function uploadedFileUrl($uploads_file_url)
{
    $url = '';
    if (!empty($uploads_file_url)) {
        $url = url($uploads_file_url);
    }

    return $url;
}

function debug($arg)
{
    echo '<pre>';
    print_r($arg);
    echo '</pre>';
    exit;
}


function titleMetaTags($title = '', $keywords = '')
{
    $title = ($title) ? $title : config('app.name');
    $csrf_token = csrf_token();
    $icon = asset('common/images/logo.jpeg');
    $description = '';
    $author = config('app.name');
    $robots = 'index, follow';

    $og_title = $title;
    $og_description = '';
    $og_image = '';
    $og_url = '';

    $twitter_card = '';
    $twitter_title = '';
    $twitter_description = '';
    $twitter_image = '';

    $html = '<meta charset="UTF-8">';
    $html .= '<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">';
    $html .= '<meta name="csrf-token" content="' . $csrf_token . '">';
    $html .= '<link rel="icon" href="' . $icon . '" type="image/x-icon">';
    $html .= '<link rel="shortcut icon" href="' . $icon . '" type="image/x-icon">';
    $html .= '<meta name="description" content="' . $description . '">';


    $html .= '<meta name="keywords" content="' . $keywords . '">';
    $html .= '<meta name="author" content="' . $author . '">';
    $html .= '<meta name="robots" content="' . $robots . '">';

    //opengraph for social media sharing
    $html .= '<meta property="og:title" content="' . $og_title . '">';
    $html .= '<meta property="og:description" content="' . $og_description . '">';
    $html .= '<meta property="og:image" content="' . $og_image . '">';
    $html .= '<meta property="og:url" content="' . $og_url . '">';

    //Twitter Card Meta Tags
    $html .= '<meta property="twitter::card" content="' . $twitter_card . '">';
    $html .= '<meta property="twitter::title" content="' . $twitter_title . '">';
    $html .= '<meta property="twitter::description" content="' . $twitter_description . '">';
    $html .= '<meta property="twitter::image" content="' . $twitter_image . '">';

    $html .= '<title>' . $title . '</title>';
    echo $html;
}

function configDate($date)
{
    return date(DATE_FORMAT, strtotime($date));
}

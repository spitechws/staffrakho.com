<?php

#Database Default
const BUSINESS_TYPES = [
    '1' => 'Distributer',
    '2' => 'Whole Seller',
    '3' => 'Retailer',
];
const SETTINGS = [
    'site_name' => 'Staff Rakho',
    'about' => 'Staff Rakho',
    'facebook' => '',
    'instagram' => '',
    'linkedin' => '',
    'twitter' => '',
    'site_email' => 'info@staffrakho.com',
    'site_contact' => ''
];


#Routes
const ROUTE_CATEGORY = '/dashboard/category';
const ROUTE_JOBS = '/dashboard/job';
const ROUTE_POST = '/dashboard/post';
const ROUTE_CANDIDATE = '/dashboard/candidate';
const ROUTE_TESTIMONIALS = '/dashboard/testimonial';
const ROUTE_EMPLOYER = '/dashboard/employer';
const ROUTE_MY_JOBS = '/jobs/myjobs';


#Message
const STATUS_UPDATED_SUCCESSFULLY = 'Status Updated Successfully!';

#Validation
const REQUIRED_MIN4 = 'required|min:4';
const VALIDATE_MOBILE = 'required|digits:10';
const VALIDATE_EMAIL = 'required|string|email|max:255';
const VALIDATE_PASSWORD = 'required|min:8|regex:/[A-Z]/|regex:/[a-z]/|regex:/[0-9]/|regex:/[@$!%*#?&]/';

<?php

#Database Default
const BUSINESS_TYPES = [
    '1' => 'Distributer',
    '2' => 'Whole Seller',
    '3' => 'Retailer',
];

const SETTINGS = [
    'site_name' => 'Staff Rakho',
    'about' => 'Staff Rakho" platform is useful for each and every businesses to grow through providing employers and job seekers',
    'facebook' => 'https://www.facebook.com/profile.php?id=100093998520684',
    'instagram' => 'https://instagram.com/staffrakho?igshid=MzRlODBiNWFlZA==',
    'whatsapp' => '6263588143 , 7000857454',
    'youtube' => 'https://youtube.com/@StaffRakho',
    'site_email' => 'info@staffrakho.com',
    'site_contact' => '6263588143 , 7000857454'
];



const COOKIE_USER_ROLE = 'staffrakho_role';
const COOKIE_ACTIVE_LANG = 'active_lang';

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

#Other
const DEFAULT_LANG = 'en';
const AUTH_TYPE_APP = 'staffrakho';
const AUTH_TYPE_GOOGLE = 'google';
const USER_ROLE = 'user_role';

const USER_TYPE_ADMIN = 'admin';
const USER_TYPE_EMPLOYER = 'employer';
const USER_TYPE_SEEKER = 'seeker';
const DATE_FORMAT = 'd/M/Y';
const RELATIONS_ARRAY = [
    '1' => 'Brother',
    '2' => 'Sister',
    '3' => 'Spouse',
    '4' => 'Father',
    '5' => 'Mother',
    '6' => 'Other',
];

const TRANSPORT_FACILITY = [
    '1' => 'Auto',
    '2' => 'Bus',
    '3' => 'Motor Cycle',
    '4' => 'Cycle',
];

const PHYSICALLY_FIT = [
    '1' => 'Ultra-Thin',
    '2' => 'Fit',
    '3' => 'Medium',
    '4' => 'Fatty',
];

const FLOOR = [
    '0' => 'Ground Floor',
    '1' => 'First Floor',
    '2' => 'Second Floor',
    '3' => 'Third Floor',
    '4' => 'Fourth Floor',
];

const WORKING_DAYS = [
    '1' => 'Mon',
    '2' => 'Tue',
    '3' => 'Wed',
    '4' => 'Thu',
    '5' => 'Fri',
    '6' => 'Sat',
    '7' => 'Sun',
];

const COMPANY_LOOK = [
    '1' => 'Simple',
    '2' => 'Average',
    '3' => 'Premium'
];

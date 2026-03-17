<?php

const STATUS_ACTIVE = 1;
#Database Default
const BUSINESS_TYPES = [
    0 => 'Others',
    1 => 'Distributer',
    2 => 'Whole Seller',
    3 => 'Retailer',
    4 => 'Service Provider',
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

const FRONTEND_DEFAULT_PAGE_SIZE = 50;
const SHOW_ADS = false;
const COOKIE_USER_ROLE = 'staffrakho_role';
const COOKIE_ACTIVE_LANG = 'active_lang';

#Routes
const ROUTE_CATEGORY = '/dashboard/category';
const ROUTE_JOBS = '/dashboard/job';
const ROUTE_POST = '/dashboard/post';
const ROUTE_CMS = '/dashboard/cms';
const ROUTE_CANDIDATE = '/dashboard/candidate';
const ROUTE_TESTIMONIALS = '/dashboard/testimonial';
const ROUTE_EMPLOYER = '/dashboard/employer';
const ROUTE_DELETE = '/delete/{id}';
const ROUTE_EDIT = '/edit/{id}';
const ROUTE_TOGGLE = '/toggle/{id}';



const REGX_MOBILE = '/^[0-9]{10}$/';

#Message
const STATUS_UPDATED_SUCCESSFULLY = 'Status Updated Successfully!';
const MESSAGE_OTP_EXPIRED = 'Either OTP expired or invalid';


#Validation
const VALIDATE_DATE = 'required|date';
const VALIDATE_OPTIONAL_DATE = 'nullable|date';
const VALIDATE_NAME = 'required';
const REQUIRED_MIN4 = 'required|min:4';
const VALIDATE_MOBILE = 'required|digits:10';
const VALIDATE_OTP = 'required|digits:6';
const VALIDATE_EMAIL = 'required|string|email|max:255';
const VALIDATE_PASSWORD = 'required';
const VALIDATE_DATE_FORMAT = 'required|date_format:Y-m-d';
const VALIDATE_ZIP = 'required|digits:6';
const VALIDATE_ID = 'required|numeric|min:1';
const VALIDATE_PHOTO = 'required|image|mimes:jpeg,png,jpg,gif|max:5120'; // 5 MB max size (5120 KB)
const VALIDATE_RESUME = 'required|mimes:pdf|max:5120'; // PDF format, 5 MB max size (5120 KB)
const VALIDATE_NULLABLE_PHOTO = 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120';

#Other
const DEFAULT_LANG = 'en';
const AUTH_TYPE_APP = 'staffrakho';
const AUTH_TYPE_GOOGLE = 'google';
const USER_ROLE = 'user_role';

const USER_TYPE_ADMIN = 'admin';
const USER_TYPE_EMPLOYER = 'employer';
const USER_TYPE_SEEKER = 'seeker';
const API_USER_TYPE = [
    USER_TYPE_EMPLOYER,
    USER_TYPE_SEEKER
];
const API_ALL_USER_TYPE = [
    USER_TYPE_EMPLOYER,
    USER_TYPE_SEEKER,
    USER_TYPE_ADMIN
];
const DATE_FORMAT = 'd/M/Y';
const DATETIME_FORMAT = 'd/M/Y h:i:s a';

const RELATIONS_ARRAY = [
    '1' => 'Brother',
    '2' => 'Sister',
    '3' => 'Spouse',
    '4' => 'Father',
    '5' => 'Mother',
    '6' => 'Other',
];

const STATUS_ARRAY = [
    '0' => 'InActive',
    '1' => 'Active'
];


const JOB_LOOKING_STATUS = [
    1 => 'Currently Not Working (I need job)',
    2 => 'Currently Working (Not looking for job)',
    3 => 'Currently Working (Interested in new Job)'
];

const MARRITAL_STATUS_ARRAY = [
    1 => 'Annulled',
    2 => 'Co-habiting',
    3 => 'Separated',
    4 => 'Single',
    5 => 'Widowed',
    6 => 'Married',
];

const YES_NO_ARRAY = [
    'Yes' => 'Yes',
    'No' => 'No'
];

const EDUCATION_ARRAY = [
    1 => 'Not required',
    2 => '10th',
    3 => '12th',
    4 => 'Graduate',
    5 => 'Masters/Post Graduate',
    6 => 'PHD'
];

const AGE_RANGE = [
    0 => '14-20 years',
    1 => '20-25 years',
    2 => '25-35 years',
    3 => '35-45 years',
    4 => '45-55 years',
    5 => '55 plus years',
];

const SHORT_TERM_JOB_DURATION = [
    1 => '1 Day',
    2 => '1 Week',
    3 => '1 Month',
    4 => '3 Months',
    5 => '6 Months'
];

const SALARY_RANGE = [
    0 => 'Negotiable',
    1 => '2000-5000',
    2 => '5000-10000',
    3 => '10000-20000',
    4 => '20000-30000',
    5 => '30000-50000',
    6 => '50000-100000',
    7 => 'More than 100000'
];

const EXPERIENCE_ARRAY = [
    '0' => '0-1 Year',
    '1' => '1-2 Years',
    '2' => '2-5 Years',
    '3' => '5-10 Years',
    '4' => '10-15 Years',
    '5' => '15+ Years',
];


const TRANSPORT_FACILITY = [
    '1' => 'Auto',
    '2' => 'Bus',
    '3' => 'Motor Cycle',
    '4' => 'Cycle',
];

const PHYSICALLY_FIT = [
    '1' => 'Slim',
    '2' => 'Average',
    '3' => 'Fit'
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

const JOB_TYPE = [
    '1' => 'Full-Time',
    '2' => 'Part-Time',
    '3' => 'Work From Home',
];

const PROFILE_TYPE = [
    'skilled' => 'Skilled',
    'un_skilled' => 'Unskilled',
];


const MESSAGE_GROUP = [
    'employer' => 'Employer',
    'job_seeker' => 'Job Seeker',
    'both' => 'Both'
];

const MESSAGE_DISPLAY_PAGE = [
    'profile' => 'Profile',
];

const CMS_DEVICE = [
    'web' => 'Web',
    'mobile' => 'Mobile',
];


const MSG_PROFILE_NOT_COMPLETED = 'Please complete your profile first';
const DATA_MISSING = 'Data missing, Try again';
const ERROR_LOG_SUBMITTED = 'Error log submitted successfully';

const GENDER_ARRAY = [
    'male' => 'Male',
    'female' => 'Female'
];


const STATUS = 'status';
const MESSAGE = 'message';
const JOB_SELECT_FIELDS = [
    'j.*',
    'c.logo as company_logo',
    'c.cname as company_name',
    'c.company_look',
    'c.business_type',
    'cat.name as category_name',
    'scat.name as sub_category_name',
    'sta.state_name',
    'cit.city_name'
];

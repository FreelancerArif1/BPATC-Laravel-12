<?php

namespace App\Helpers;

use App\Mail\EmailNotification;
use App\Mail\SendOtp;
use App\Models\CustomOption;
use App\Models\Notification;
use App\Models\Order;
use App\Models\OrderTruck;
use App\Models\OrderTruckDriver;
use App\Models\Truck;
use Illuminate\Http\Request;
use App\Models\Right;
use App\Models\RoleRight;
use App\Models\Setting;
use App\Models\Otp;
use App\Models\Translation;
use App\Models\User;
use Carbon\Carbon;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;

class Helper
{
    public static function hasRight($right, $role_id = null)
    {
        if ($role_id != null) {
            $role = $role_id;
        } else {
            $role = \Auth::user()->role;
        }
        $right = Right::where('name', $right)->first();
        if ($right) {
            if (RoleRight::where('role_id', $role)->where('right_id', $right->id)->where('permission', 1)->exists()) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }
    public static function getSettings($key)
    {
        $settings = Setting::where('key', $key)->first();
        if (!is_null($settings)) {
            return $settings->value;
        } else {
            return false;
        }
    }
    public static function generateUsername($string)
    {
        $user_name = str_replace(' ', '', $string);
        if (!User::where('user_name', $user_name)->exists()) {
            return strtolower($user_name);
        }
        $number = 1;
        do {
            $number++;
            $user_name = $string . $number;
        } while (User::where('user_name', $user_name)->exists());

        return strtolower($user_name);
    }
    public static function checkotp($email, $otp)
    {
        $user = User::where('email', $email)->first();

        $otpExpirationTime = Carbon::parse($user->otp_expiry);
        $currentTime = Carbon::now(Helper::getSettings('application_timezone'));

        if ($user->otp_status == 0) {
            $response = [
                'status' => 0,
                'msg' => 'Otp is used.'
            ];
            return $response;
        } elseif ($user->otp != $otp) {
            $response = [
                'status' => 0,
                'msg' => 'Otp does not matched.'
            ];
            return $response;
        } else {
            if ($currentTime->gt($otpExpirationTime)) {
                $response = [
                    'status' => 0,
                    'msg' => 'OTP has expired.'
                ];
                return $response;
            } else {
                $response = [
                    'status' => 1,
                    'msg' => 'OTP id valid.'
                ];
                return $response;
            }
        }
    }
    public static function distance($pickupLat = null, $pickupLng = null, $destinationLat = null, $destinationLng = null)
    {
        $apiKey = config('services.google_maps.api_key');
        $client = new Client();

        $result = [];

        if ($pickupLat && $pickupLng) {
            $pickupResponse = $client->get("https://maps.googleapis.com/maps/api/geocode/json", [
                'query' => [
                    'latlng' => "$pickupLat,$pickupLng",
                    'key' => $apiKey,
                ],
            ]);
            $pickupData = json_decode($pickupResponse->getBody(), true);
            $result["pickup_location"] = $pickupData['results'][0]['formatted_address'];
        } else {
            $result["pickup_location"] = null;
        }

        if ($destinationLat && $destinationLng) {
            $dropResponse = $client->get("https://maps.googleapis.com/maps/api/geocode/json", [
                'query' => [
                    'latlng' => "$destinationLat,$destinationLng",
                    'key' => $apiKey,
                ],
            ]);
            $dropData = json_decode($dropResponse->getBody(), true);
            $result["drop_location"] = $dropData['results'][0]['formatted_address'];
        } else {
            $result["drop_location"] = null;
        }

        if ($pickupLat && $pickupLng && $destinationLat && $destinationLng) {
            $response = $client->get("https://maps.googleapis.com/maps/api/directions/json", [
                'query' => [
                    'origin' => "$pickupLat,$pickupLng",
                    'destination' => "$destinationLat,$destinationLng",
                    'key' => $apiKey,
                    'mode' => 'driving',
                    'avoid' => 'ferries',
                ],
            ]);

            $data = json_decode($response->getBody(), true);
            $distance_meter = $data['routes'][0]['legs'][0]['distance']['value'];
            $distance_km = $distance_meter / 1000;
            $result["distance"] = ceil($distance_km);
        } else {
            $result["distance"] = null;
        }

        return $result;
    }
    public static function findDistance($pickupLat = null, $pickupLng = null, $destinationLat = null, $destinationLng = null)
    {
        $apiKey = config('services.google_maps.api_key');
        $client = new Client();

        try {
            if ($pickupLat && $pickupLng && $destinationLat && $destinationLng) {
                $response = $client->get("https://maps.googleapis.com/maps/api/directions/json", [
                    'query' => [
                        'origin' => "$pickupLat,$pickupLng",
                        'destination' => "$destinationLat,$destinationLng",
                        'key' => $apiKey,
                        'mode' => 'driving',
                        'avoid' => 'ferries',
                    ],
                ]);

                $data = json_decode($response->getBody(), true);
                $distance_meter = $data['routes'][0]['legs'][0]['distance']['value'];
                $distance_km = $distance_meter / 1000;
                $distance = number_format($distance_km, 2);
            } else {
                $distance = -1;
            }
        } catch (\Exception $e) {
            $distance = -1;
        }

        return $distance;
    }
    public static function sendPushNotification($device_token, $title, $body, $image)
    {
        $data = [
            'to' => $device_token,
            'content_available' => true,
            "sticky" => true,
            'notification' => [
                'title' => $title,
                'body' => $body,
                'style' => 'picture',
                "image" => env("APP_URL") . $image,
            ],
            'data' => [
                'title' => $title,
                'body' => json_encode($body),
                'status' => 'done',
                "image" => env("APP_URL") . $image,
            ],
        ];
        $curl = curl_init();
        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => "https://fcm.googleapis.com/fcm/send",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_HTTPHEADER => array(
                    "Authorization: key=AAAAIZKFubk:APA91bEy2Vc3H0-f6OO6ZggCJ8fuz8PRZjIlbYQgZc2HY7ctVdgJ88zOtfTHW1GjxHVCajpztOG-dPQOWmq4rvambuX8nXTHCgs7v9xU9KjR9Jdf3TBSt4V1SkU1yg73rPoVx66fGGJ7",
                    "Content-Type: application/json"
                ),
            )
        );
        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response);
    }
    public static function sendPushNotificationToDriver($device_token, $title, $body, $image)
    {
        $data = [
            'to' => $device_token,
            'content_available' => true,
            "sticky" => true,
            'notification' => [
                'title' => $title,
                'body' => $body,
                'style' => 'picture',
                "image" => env("APP_URL") . $image,
            ],
            'data' => [
                'title' => $title,
                'body' => json_encode($body),
                'status' => 'done',
                "image" => env("APP_URL") . $image,
            ],
        ];
        $curl = curl_init();
        curl_setopt_array(
            $curl,
            array(
                CURLOPT_URL => "https://fcm.googleapis.com/fcm/send",
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "POST",
                CURLOPT_POSTFIELDS => json_encode($data),
                CURLOPT_HTTPHEADER => array(
                    "Authorization: key=AAAACuw0r34:APA91bHvp4YUEMvxTY7xvp6DZm5TQEQ48IEdrGT-cCK9nnxamRrEgtcnPNkIlaHNDj0iF5zuPnXgXvwyDf5f-WMN_vn9zcMla0IypsnuFD9EHoqSMbeZBn3wjV5L0m22sq6nWut-DB5G",
                    "Content-Type: application/json"
                ),
            )
        );
        $response = curl_exec($curl);
        curl_close($curl);
        return json_decode($response);
    }
    public static function storeNotification($user_id, $order_id, $notification_title, $notification_description, $receiver_id = null, $click_action = null, $status = null, $receiver_role = null)
    {
        $notification = new Notification();
        $notification->user_id = $user_id;
        $notification->order_id = $order_id;
        $notification->title = $notification_title;
        $notification->description = $notification_description;
        $notification->receiver_id = $receiver_id;
        $notification->click_action = $click_action;
        $notification->status = $status;
        $notification->receiver_role = $receiver_role ? $receiver_role : null;
        $notification->save();
    }
    public static function sendNotificationToServer()
    {
        $response = Http::post(env('NODE_URL') . '/send-notification', []);
    }
    public static function formatNumber($number)
    {
        $parts = explode('.', $number);
        $formatted_integer = number_format($parts[0], 0, '', ',');
        $formatted_number = isset($parts[1]) ? $formatted_integer . '.' . $parts[1] : $formatted_integer;
        return $formatted_number;
    }
    public static function orderDeleteFunctionality($order_id)
    {
        $drivers = User::whereHas('order_truck_drivers', function ($query) use ($order_id) {
            $query->whereIn('status', [1, 3, 4])->whereHas('order_truck', function ($query) use ($order_id) {
                $query->whereIn('status', [1, 3, 4])->whereHas('order', function ($query) use ($order_id) {
                    $query->where('id', $order_id)->whereIn('status', [1, 2, 6, 7, 9]);
                });
            });
        })->get();
        foreach ($drivers as $driver) {
            $driver->is_assigned = 0;
            $driver->save();
        }


        $trucks = Truck::whereHas('order_trucks', function ($query) use ($order_id) {
            $query->whereIn('status', [1, 3, 4])->whereHas('order', function ($query) use ($order_id) {
                $query->where('id', $order_id)->whereIn('status', [1, 2, 6, 7, 9]);
            });
        })->get();

        foreach ($trucks as $truck) {
            $truck->is_assigned = 0;
            $truck->save();
        }

        $order_truck_drivers = OrderTruckDriver::whereHas('order_truck', function ($query) use ($order_id) {
            $query->whereNotIn('status', [5])->whereHas('order', function ($query) use ($order_id) {
                $query->where('id', $order_id)->whereNotIn('status', [8]);
            });
        })->get();

        foreach ($order_truck_drivers as $order_truck_driver) {
            $order_truck_driver->delete();
        }

        $order_trucks = OrderTruck::whereNotIn('status', [5])->whereHas('order', function ($query) use ($order_id) {
            $query->where('id', $order_id)->whereNotIn('status', [8]);
        })->get();

        foreach ($order_trucks as $order_truck) {
            $order_truck->delete();
        }
    }
    // public static function sendEmail($data) {
    //     $recipient = User::find($data['recipient_id']);
    //     Mail::to($recipient->email)->send(new EmailNotification($data));
    // }
    public static function sendOtpEmail($data)
    {
        Mail::to($data['email'])->send(new SendOtp($data));
    }
    // public static function driverAcceptOrder($driver_id, $order_id) {
    //     try {
    //         if (!User::find($driver_id)) {
    //             $data['status'] = 0;
    //             $data['data'] = "No user found with this id.";
    //             return $data;
    //         }
    //         DB::beginTransaction();
    //         $order = Order::find($order_id);
    //         if (!$order) {
    //             $response = [
    //                 "status" => 0,
    //                 "data" => 'No order found.'
    //             ];
    //             return $response;
    //         }
    //         $order->status = 6;
    //         $order->save();

    //         $order_truck_driver = OrderTruckDriver::where('driver_id', $driver_id)
    //             ->whereNotIn('status', [6])
    //             ->whereHas('order_truck', function ($query) use ($order_id) {
    //                 $query->where('order_id', $order_id)->whereNotIn('status', [6]);
    //             })->first();
    //         if (!$order_truck_driver) {
    //             $response = [
    //                 "status" => 0,
    //                 "data" => 'The driver is not assigned in this order.'
    //             ];
    //             return $response;
    //         }
    //         $order_truck_driver->status = 3;
    //         $order_truck_driver->save();

    //         Helper::storeNotification($driver_id, $order_id, 'Order Accepted', 'has accepted an order.', $order->user->id, 1, 7, null);
    //         Helper::storeNotification($driver_id, $order_id, 'Order Accepted', 'has accepted an order.', null, 1, 7, 1);
    //         Helper::storeNotification($driver_id, $order_id, 'Order Accepted', 'has accepted an order.', null, 1, 7, 2);
    //         Helper::sendNotificationToServer();
    //         Helper::sendPushNotification($order->user->device_token, 'Order accepted.', 'Driver accepted order.', 'Image');

    //         $dispatchers = User::whereIn('role', [1,2])->get();
    //         foreach ($dispatchers as $dispatcher) {
    //             $email_data = [
    //                 'actor_id' => $driver_id,
    //                 'action' => 23,
    //                 'recipient_id' => $dispatcher->id,
    //                 'order_id' => $order->id,
    //             ];
    //             Helper::sendEmail($email_data);
    //         }

    //         DB::commit();

    //         $response = [
    //             "status" => 1,
    //             "data" => $order
    //         ];
    //     } catch (\Exception $e) {
    //         DB::rollBack();
    //         $response = [
    //             "status" => 0,
    //             "data" => $e->getMessage()
    //         ];
    //     }

    //     return $response;
    // }
    public static function sendEmail($email, $subject, $data, $template = 'default')
    {
        try {
            Mail::send('mails.' . $template, ['data' => $data], function ($message) use ($email, $subject) {
                $message->from(env('MAIL_FROM_ADDRESS'), $subject);
                $message->to($email)->subject($subject);
            });
            $response = [
                'status' => 1
            ];
            return $response;
        } catch (\Exception $e) {
            $response = [
                'status' => 0,
                'msg' => 'Email not sent.',
                'error' => $e->getTrace(),
                'errors' => $e->getMessage()
            ];
            return $response;
        }
    }

    public static function convertDateToBangla($date)
    {
        // Mapping of English digits to Bangla digits
        $digitMap = [
            '0' => '০',
            '1' => '১',
            '2' => '২',
            '3' => '৩',
            '4' => '৪',
            '5' => '৫',
            '6' => '৬',
            '7' => '৭',
            '8' => '৮',
            '9' => '৯'
        ];

        // Mapping of English months to Bangla months
        $months = [
            '01' => 'জানুয়ারি',
            '02' => 'ফেব্রুয়ারি',
            '03' => 'মার্চ',
            '04' => 'এপ্রিল',
            '05' => 'মে',
            '06' => 'জুন',
            '07' => 'জুলাই',
            '08' => 'আগস্ট',
            '09' => 'সেপ্টেম্বর',
            '10' => 'অক্টোবর',
            '11' => 'নভেম্বর',
            '12' => 'ডিসেম্বর'
        ];

        // Split the date into day, month, and year
        $dateParts = explode('-', $date);
        if (count($dateParts) != 3) {
            return $date; // Return the original date if it's not in the expected format
        }

        $day = $dateParts[0];
        $month = $dateParts[1];
        $year = $dateParts[2];

        // Convert day and year digits to Bangla
        $banglaDay = str_replace(array_keys($digitMap), $digitMap, $day);
        $banglaYear = str_replace(array_keys($digitMap), $digitMap, $year);

        // Convert the month to Bangla
        $banglaMonth = $months[$month] ?? $month;

        // Return the formatted Bangla date
        return $banglaDay . ' ' . $banglaMonth . ' ' . $banglaYear;
    }

    public static function convertToBengaliDate($gregorianDate)
    {
        // Define Bengali months and their corresponding numeric values
        $bengaliMonths = [
            1 => 'বৈশাখ',  // Boishakh
            2 => 'জ্যৈষ্ঠ', // Joishtho
            3 => 'আষাঢ়',   // Asharh
            4 => 'শ্রাবণ',  // Srabon
            5 => 'ভাদ্র',   // Bhadro
            6 => 'আশ্বিন',  // Ashwin
            7 => 'কার্তিক', // Kartik
            8 => 'অগ্রহায়ণ', // Agrahayan
            9 => 'পৌষ',    // Poush
            10 => 'মাঘ',    // Magh
            11 => 'ফাল্গুন', // Falgun
            12 => 'চৈত্র',  // Chaitro
        ];

        // Define Bengali numerals mapping
        $bengaliNumerals = [
            '0' => '০',
            '1' => '১',
            '2' => '২',
            '3' => '৩',
            '4' => '৪',
            '5' => '৫',
            '6' => '৬',
            '7' => '৭',
            '8' => '৮',
            '9' => '৯'
        ];

        // Convert the input Gregorian date to a DateTime object
        $dateTime = new DateTime($gregorianDate);

        // Extract year, month, and day from the DateTime object
        $year = (int) $dateTime->format('Y');
        $month = (int) $dateTime->format('m');
        $day = (int) $dateTime->format('d');

        // Calculate Bengali year (Bengali year starts approximately 594 years earlier)
        $bengaliYear = $year - 593; // Adjusting the year

        // Convert day and year to Bengali numerals
        $bengaliDay = strtr($day, $bengaliNumerals);
        $bengaliYear = strtr($bengaliYear, $bengaliNumerals);

        // Retrieve Bengali month name from the array
        $bengaliMonth = $bengaliMonths[$month];

        // Format the Bengali date string
        $bengaliDate = sprintf('%s %s %s', $bengaliDay, $bengaliMonth, $bengaliYear);

        return $bengaliDate;
    }

    public static function getFieldObject($field_name)
    {
        $formConfig = CustomOption::where('type', 'form_setup')->first();
        $jsonString = $formConfig->value;
        $formFields = json_decode($jsonString, true);
        $filteredArray = array_filter($formFields, function ($field) use ($field_name) {
            return $field['field_name'] === $field_name;
        });
        $specificField = array_values($filteredArray)[0] ?? null;
        return $specificField;
    }
}

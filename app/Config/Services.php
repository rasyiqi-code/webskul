<?php

namespace Config;

use CodeIgniter\Config\BaseService;

/**
 * Services Configuration file.
 *
 * Services are simply other classes/libraries that the system uses
 * to do its job. This is used by CodeIgniter to allow the core of the
 * framework to be swapped out easily without affecting the usage within
 * the rest of your application.
 *
 * This file holds any application-specific services, or service overrides
 * that you might need. An example has been included with the general
 * method format you should use for your service methods. For more examples,
 * see the core Services file at system/Config/Services.php.
 */
class Services extends BaseService
{
    public static function admission(bool $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('admission');
        }
        return new \App\Libraries\Admission();
    }

    public static function exam_cards(bool $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('exam_cards');
        }
        return new \App\Libraries\Exam_cards();
    }

    public static function exam_attendances(bool $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('exam_attendances');
        }
        return new \App\Libraries\Exam_attendances();
    }

    public static function meeting_attendances(bool $getShared = true)
    {
        if ($getShared) {
            return static::getSharedInstance('meeting_attendances');
        }
        return new \App\Libraries\Meeting_attendances();
    }
}

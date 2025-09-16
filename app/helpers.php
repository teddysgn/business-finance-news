<?php

if (!function_exists('sys_config')) {
    /**
     * Get system configuration value
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    function sys_config($key, $default = null)
    {
        return \App\Models\SysOption::get($key, $default);
    }
}

if (!function_exists('set_sys_config')) {
    /**
     * Set system configuration value
     *
     * @param string $key
     * @param mixed $value
     * @param string $type
     * @param string|null $description
     * @return \App\Models\SysOption
     */
    function set_sys_config($key, $value, $type = 'string', $description = null)
    {
        return \App\Models\SysOption::set($key, $value, $type, $description);
    }
}

if (!function_exists('company_info')) {
    /**
     * Get company information
     *
     * @param string|null $key
     * @return mixed
     */
    function company_info($key = null)
    {
        $info = [
            'name' => sys_config('company_name', ''),
            'email' => sys_config('company_email', ''),
            'phone' => sys_config('company_phone', ''),
            'address' => sys_config('company_address', ''),
            'logo' => sys_config('company_logo', ''),
        ];

        return $key ? ($info[$key] ?? null) : $info;
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SysOption extends Model
{
    use HasFactory;

    protected $table = 'sys_options';

    protected $fillable = [
        'option_name',
        'option_value',
        'option_type',
        'description',
        'autoload'
    ];

    protected $casts = [
        'autoload' => 'boolean',
    ];

    /**
     * Get option value by name
     */
    public static function get($name, $default = null)
    {
        $option = static::where('option_name', $name)->first();

        if (!$option) {
            return $default;
        }

        return static::castValue($option->option_value, $option->option_type);
    }

    /**
     * Set option value
     */
    public static function set($name, $value, $type = 'string', $description = null)
    {
        $optionValue = static::prepareValue($value, $type);

        return static::updateOrCreate(
            ['option_name' => $name],
            [
                'option_value' => $optionValue,
                'option_type' => $type,
                'description' => $description,
                'autoload' => true
            ]
        );
    }

    /**
     * Set multiple options at once
     */
    public static function setMany(array $options)
    {
        foreach ($options as $name => $data) {
            if (is_array($data)) {
                static::set(
                    $name,
                    $data['value'],
                    $data['type'] ?? 'string',
                    $data['description'] ?? null
                );
            } else {
                static::set($name, $data);
            }
        }
    }

    /**
     * Get all options as array
     */
    public static function getAll($autoloadOnly = true)
    {
        $query = static::query();

        if ($autoloadOnly) {
            $query->where('autoload', true);
        }

        $options = $query->get();
        $result = [];

        foreach ($options as $option) {
            $result[$option->option_name] = static::castValue($option->option_value, $option->option_type);
        }

        return $result;
    }

    /**
     * Delete option by name
     */
    public static function deleteOption($name)
    {
        return static::where('option_name', $name)->delete();
    }

    /**
     * Cast value based on type
     */
    protected static function castValue($value, $type)
    {
        switch ($type) {
            case 'boolean':
                return (bool) $value;
            case 'integer':
                return (int) $value;
            case 'float':
                return (float) $value;
            case 'json':
                return json_decode($value, true);
            case 'array':
                return json_decode($value, true) ?: [];
            default:
                return $value;
        }
    }

    /**
     * Prepare value for storage
     */
    protected static function prepareValue($value, $type)
    {
        switch ($type) {
            case 'boolean':
                return $value ? '1' : '0';
            case 'json':
            case 'array':
                return json_encode($value);
            default:
                return (string) $value;
        }
    }
}

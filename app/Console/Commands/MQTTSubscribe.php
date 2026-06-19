<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Services\MQTTService;
use App\Models\Sensor;
use App\Models\Device;

class MQTTSubscribe extends Command
{
    protected $signature = 'mqtt:subscribe';

    protected $description = 'Subscribe MQTT Topics';

    public function handle()
    {
        $mqtt = MQTTService::connect('laravel-subscriber');

        $this->info('MQTT Listening...');

        $mqtt->subscribe('iot/sensor/suhu', function ($topic, $message) {
            $this->info("TOPIC: $topic");
            $this->info("MESSAGE: $message");

            try {
                Sensor::create([
                    'nama_sensor' => 'Suhu',
                    'data' => $message,
                    'status' => 1,
                ]);
                $this->info("✓ Sensor Suhu saved successfully");
            } catch (\Exception $e) {
                $this->error("✗ Error saving Sensor Suhu: " . $e->getMessage());
            }
        }, 0);

        $mqtt->subscribe('iot/sensor/kelembapan', function ($topic, $message) {
            $this->info("TOPIC: $topic");
            $this->info("MESSAGE: $message");

            try {
                Sensor::create([
                    'nama_sensor' => 'Kelembapan',
                    'data' => $message,
                    'status' => 1,
                ]);
                $this->info("✓ Sensor Kelembapan saved successfully");
            } catch (\Exception $e) {
                $this->error("✗ Error saving Sensor Kelembapan: " . $e->getMessage());
            }
        }, 0);

        $mqtt->subscribe('iot/device/status', function ($topic, $message) {
            $this->info("TOPIC: $topic");
            $this->info("MESSAGE: $message");

            try {
                $data = json_decode($message, true);

                Device::updateOrCreate(
                    ['serial_number' => $data['device_id']],
                    [
                        'status' => $data['status'],
                        'topic' => $topic,
                    ]
                );
                $this->info("✓ Device status updated successfully");
            } catch (\Exception $e) {
                $this->error("✗ Error updating device status: " . $e->getMessage());
            }
        }, 0);

        $mqtt->loop(true);
    }
}

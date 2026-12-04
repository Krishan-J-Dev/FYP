<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TroubleshootGuide;

class TroubleshootGuideSeeder extends Seeder
{
    public function run(): void
    {
        TroubleshootGuide::insert([
            [
                'vehicle_category' => 'Bike',
                'title'            => 'Engine Not Starting (Spark Plug & Kill Switch Check)',
                'difficulty'       => 'Easy (5 mins)',
                'symptoms'         => 'Starter motor cranks or kick-starter moves freely, but engine fails to fire.',
                'steps'            => "1. Ensure the red Engine Kill Switch on the right handlebar is in the ON/RUN position.\n2. Check the fuel petcock valve is turned ON or switched to RESERVE.\n3. Pull off the spark plug cap, unscrew the plug using the bike toolkit spanner, and wipe off carbon or fuel moisture.\n4. Re-attach the plug tightly and try starting again.",
                'tools_needed'     => 'Spark plug spanner, Dry cloth',
                'video_url'        => 'https://www.youtube.com/embed/6a-B9_6h3lA',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'vehicle_category' => 'Three-Wheeler',
                'title'            => 'Accelerator or Clutch Cable Snap Emergency Fix',
                'difficulty'       => 'Medium (10-15 mins)',
                'symptoms'         => 'Throttle twists loosely without engine revving, or clutch lever feels completely slack.',
                'steps'            => "1. Park safely on the road shoulder and turn on hazard lights.\n2. Open the rear engine hood and inspect the cable end near the carburetor or clutch arm.\n3. If you carry a spare inner cable, thread it through the outer sleeve and tighten the brass barrel clamp.\n4. If no spare cable is available, request a nearby mechanic via BreakdownHelp.",
                'tools_needed'     => '10mm spanner, Pliers, Spare inner cable',
                'video_url'        => 'https://www.youtube.com/embed/v3uL1N3p7zQ',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'vehicle_category' => 'Car',
                'title'            => 'Dead Battery Jump-Start Procedure',
                'difficulty'       => 'Easy (10 mins)',
                'symptoms'         => 'Clicking sound when turning the key, dim dashboard lights, or no crank.',
                'steps'            => "1. Park a helper vehicle close enough so jumper cables reach both batteries without vehicles touching.\n2. Turn off ignition and lights in both cars.\n3. Connect RED (+) clamp to the dead battery positive terminal, then the other RED (+) clamp to the good battery positive terminal.\n4. Connect BLACK (-) clamp to the good battery negative terminal, and the final BLACK (-) clamp to an unpainted metal bolt on your engine block.\n5. Start the helper car, wait 2 minutes, then start your car.",
                'tools_needed'     => 'Jumper cables',
                'video_url'        => 'https://www.youtube.com/embed/iI1o2hN2s48',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
            [
                'vehicle_category' => 'Lorry',
                'title'            => 'Air Brake Pressure Loss & Air Line Leak Check',
                'difficulty'       => 'Medium (10-15 mins)',
                'symptoms'         => 'Low air pressure buzzer sounds continuously and spring brakes lock the wheels.',
                'steps'            => "1. Safely chock the wheels immediately before inspecting underneath.\n2. Run the engine at fast idle (1000-1200 RPM) to build air pressure.\n3. Listen carefully around the air compressor, dryer valve, and trailer glad-hand hoses for hissing leaks.\n4. Tighten loose brass air fittings or wrap high-pressure emergency tape around minor hose pinholes to reach the nearest workshop.",
                'tools_needed'     => 'Wheel chocks, Adjustable wrench, Heavy-duty tape',
                'video_url'        => 'https://www.youtube.com/embed/9bZkp7q19f0',
                'created_at'       => now(),
                'updated_at'       => now(),
            ],
        ]);
    }
}
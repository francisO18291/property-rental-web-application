<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin
        User::create([
            'name' => 'Admin Francis',
            'email' => 'francismuriithi201@gmail.com',
            'password' => Hash::make('1@Mur!!th!'),
            'role' => 'admin',
            'phone' => '+254793529945',
            'address' => '123 Muthaiga, Nairobi',
        ]);

        // Create Landlords
        User::create([
            'name' => 'John Landlord',
            'email' => 'johnlandlord@gmail.com',
            'password' => Hash::make('123frank'),
            'role' => 'landlord',
            'phone' => '+254112417575',
            'address' => '456 Moi Avenue,Nairobi City',
        ]);

        User::create([
            'name' => 'Sarah Property Owner',
            'email' => 'sarahlandlord@gmail.com',
            'password' => Hash::make('123frank'),
            'role' => 'landlord',
            'phone' => '+254714433209',
            'address' => '789 Ruaka, Ruaka Town',
        ]);

        User::create([
            'name' => 'Michael Estate',
            'email' => 'michaellandlord@gmail.com',
            'password' => Hash::make('1223frank'),
            'role' => 'landlord',
            'phone' => '+254765529946',
            'address' => '321 Estate Road, Juja',
        ]);

        // Create Tenants
        User::create([
            'name' => 'Jane Tenant',
            'email' => 'janetenant@gmail.com',
            'password' => Hash::make('123frank'),
            'role' => 'tenant',
            'phone' => '+254735141752',
            'address' => '111 Koinage Street, Nairobi City',
        ]);

        User::create([
            'name' => 'Bob Renter',
            'email' => 'bobtenant@gmail.com',
            'password' => Hash::make('123frank'),
            'role' => 'tenant',
            'phone' => '+254756789554',
            'address' => '222 Renter Avenue, Eastliegh Town',
        ]);

        User::create([
            'name' => 'Alice Johnson',
            'email' => 'alicetenant@gmail.com',
            'password' => Hash::make('123frank'),
            'role' => 'tenant',
            'phone' => '+254734567896',
            'address' => '333 Johnson Lane, Nairobi City',
        ]);

        User::create([
            'name' => 'David Smith',
            'email' => 'davidtenant@gmail.com',
            'password' => Hash::make('123frank'),
            'role' => 'tenant',
            'phone' => '+254734567897',
            'address' => '444 Kenyatta Avenue, juba District',
        ]);

        User::create([
            'name' => 'Emma Wilson',
            'email' => 'emmawilson@gmail.com',
            'password' => Hash::make('123frank'),
            'role' => 'tenant',
            'phone' => '+254793529946',
            'address' => '555 Karen, Residential Area',
        ]);
    }
}

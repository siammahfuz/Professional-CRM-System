<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'view dashboard',
            'manage leads','view leads','create leads','edit leads','delete leads','export leads','import leads',
            'manage contacts','view contacts','create contacts','edit contacts','delete contacts',
            'manage customers','view customers','create customers','edit customers','delete customers',
            'manage companies','view companies','create companies','edit companies','delete companies',
            'manage deals','view deals','create deals','edit deals','delete deals',
            'manage opportunities','view opportunities','create opportunities','edit opportunities','delete opportunities',
            'manage tasks','view tasks','create tasks','edit tasks','delete tasks',
            'manage activities','view activities','create activities','edit activities','delete activities',
            'manage products','view products','create products','edit products','delete products',
            'manage quotations','view quotations','create quotations','edit quotations','delete quotations',
            'manage invoices','view invoices','create invoices','edit invoices','delete invoices',
            'manage tickets','view tickets','create tickets','edit tickets','delete tickets',
            'manage email templates','view email templates',
            'view reports','export reports',
            'manage users','manage roles','manage settings','view audit logs',
        ];

        foreach ($permissions as $p) {
            Permission::firstOrCreate(['name' => $p, 'guard_name' => 'web']);
        }

        $superAdmin = Role::firstOrCreate(['name' => 'Super Admin', 'guard_name' => 'web']);
        $admin = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $salesManager = Role::firstOrCreate(['name' => 'Sales Manager', 'guard_name' => 'web']);
        $salesRep = Role::firstOrCreate(['name' => 'Sales Representative', 'guard_name' => 'web']);
        $support = Role::firstOrCreate(['name' => 'Support Agent', 'guard_name' => 'web']);
        $accountant = Role::firstOrCreate(['name' => 'Accountant', 'guard_name' => 'web']);

        $superAdmin->syncPermissions(Permission::all());
        $admin->syncPermissions(Permission::all());

        $salesManager->syncPermissions([
            'view dashboard',
            'manage leads','view leads','create leads','edit leads','delete leads','export leads','import leads',
            'manage contacts','view contacts','create contacts','edit contacts','delete contacts',
            'manage customers','view customers','create customers','edit customers','delete customers',
            'manage companies','view companies','create companies','edit companies','delete companies',
            'manage deals','view deals','create deals','edit deals','delete deals',
            'manage opportunities','view opportunities','create opportunities','edit opportunities','delete opportunities',
            'manage tasks','view tasks','create tasks','edit tasks','delete tasks',
            'manage activities','view activities','create activities','edit activities','delete activities',
            'view products','view quotations','create quotations','edit quotations','view invoices',
            'view tickets','create tickets','edit tickets',
            'view reports','export reports','view email templates',
        ]);

        $salesRep->syncPermissions([
            'view dashboard',
            'view leads','create leads','edit leads','export leads',
            'view contacts','create contacts','edit contacts',
            'view customers','create customers','edit customers',
            'view companies','create companies','edit companies',
            'view deals','create deals','edit deals',
            'view opportunities','create opportunities','edit opportunities',
            'view tasks','create tasks','edit tasks',
            'view activities','create activities','edit activities',
            'view products','view quotations','create quotations',
            'view tickets','create tickets',
            'view email templates',
        ]);

        $support->syncPermissions([
            'view dashboard',
            'view contacts','view customers','view companies',
            'manage tickets','view tickets','create tickets','edit tickets','delete tickets',
            'view tasks','create tasks','edit tasks',
            'view activities','create activities','edit activities',
            'view email templates','manage email templates',
        ]);

        $accountant->syncPermissions([
            'view dashboard',
            'view customers','view companies','view deals',
            'manage products','view products','create products','edit products','delete products',
            'manage quotations','view quotations','create quotations','edit quotations','delete quotations',
            'manage invoices','view invoices','create invoices','edit invoices','delete invoices',
            'view reports','export reports',
        ]);
    }
}
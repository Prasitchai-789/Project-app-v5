# Module Blueprint

เอกสารนี้เป็นกติกากลางสำหรับแยกส่วนงานใน Laravel project นี้ให้ยกไปใช้กับ project ใหม่ได้ง่าย

## 1. โครงสร้าง Module

แต่ละส่วนงานควรแยกตาม domain เดียวกันทั้ง routes, controller, model, Livewire และ view

```text
routes/web/{module}.php
routes/api/v1.php
app/Http/Controllers/{MODULE}
app/Livewire/{MODULE}
app/Models/{MODULE}
resources/views/{module}
```

ตัวอย่าง:

```text
routes/web/hre.php
app/Http/Controllers/HRE
app/Livewire/HRE
app/Models/HRE
resources/views/hre
```

## 2. Route Rules

- `routes/web.php` ใช้สำหรับ route พื้นฐาน และ require route module เท่านั้น
- route ของแต่ละส่วนงานอยู่ใน `routes/web/{module}.php`
- ห้ามใส่ role string ซ้ำในหลายไฟล์ ให้เรียกผ่าน `ModuleAccess::webMiddleware('{module}')`
- ชื่อ route เดิมควรถูกเก็บไว้เพื่อไม่ให้เมนู, Blade, Livewire redirect พัง
- route ใหม่ควรตั้งชื่อด้วย pattern เดียวกัน เช่น `employee.dashboard`, `roles.permissions.edit`

## 3. Access Rules

สิทธิ์ระดับ module อยู่ที่ `config/modules.php`

```php
'hre' => [
    'roles' => ['developer', 'admin', 'GM', 'admin-HRE', 'user-HRE'],
],
```

ใช้ใน route:

```php
Route::middleware(ModuleAccess::webMiddleware('hre'))->group(function () {
    Route::get('/employee', [Employee::class, 'employee'])->name('employee');
});
```

กติกา:

- ใช้ role เพื่อเปิด/ปิด module
- ใช้ permission สำหรับ action ละเอียด เช่น create, update, delete, approve, export
- role และ permission หลักเก็บใน enum `App\Enums\AppRole` และ `App\Enums\AppPermission`
- seed permission ต้อง idempotent เสมอ ใช้ `firstOrCreate` หรือ `syncPermissions` ไม่ผูกกับ id คงที่

## 4. API Rules

API version แรกอยู่ที่ `routes/api/v1.php` และถูก mount ผ่าน `/api/v1`

```php
Route::middleware(ModuleAccess::apiMiddleware())->group(function () {
    Route::post('/attendances', [AttendanceController::class, 'store']);
});
```

กติกา:

- ใช้ Sanctum สำหรับ authentication
- endpoint ใหม่ต้องอยู่ใต้ `/api/v1`
- response สำเร็จใช้ `ApiResponse::success($data, $message, $status)`
- response error ใช้ `ApiResponse::error($message, $status, $errors)`
- validation ให้ใช้ FormRequest เมื่อ logic เริ่มยาว หรือใช้ร่วมกันหลาย endpoint
- controller ไม่ควรรวม business logic หนัก ให้แยกไป service/action เมื่อเริ่มซับซ้อน

รูปแบบ response:

```json
{
  "success": true,
  "message": "Success",
  "data": {}
}
```

```json
{
  "success": false,
  "message": "Forbidden",
  "errors": null
}
```

## 5. Middleware Rules

Middleware alias หลักอยู่ที่ `bootstrap/app.php`

- `role`
- `permission`
- `role_or_permission`

helper หลักอยู่ที่ `App\Support\Authorization\ModuleAccess`

- `webMiddleware('module')` สำหรับ web route
- `apiMiddleware('permission name')` สำหรับ API ที่ต้องเช็ค permission
- `roleMiddleware('module')` เมื่อต้องเอา role middleware string ไปใช้เอง

## 6. Naming Rules

ใช้รูปแบบ permission:

```text
view user
create user
update user
delete user
```

สำหรับ module ใหม่ แนะนำ:

```text
view {module}
create {module}
update {module}
delete {module}
approve {module}
export {module}
```

ตัวอย่าง:

```text
view work order
create work order
approve overtime
export employee
```

## 7. Checklist เมื่อเพิ่ม Module ใหม่

1. เพิ่ม role access ใน `config/modules.php`
2. เพิ่ม route file ใน `routes/web/{module}.php`
3. require route file ใน `routes/web.php`
4. สร้าง controller ใน `app/Http/Controllers/{MODULE}`
5. สร้าง view ใน `resources/views/{module}`
6. เพิ่ม permission ใน `App\Enums\AppPermission`
7. รัน seeder เพื่อ sync permission
8. ตรวจด้วย `php artisan route:list`

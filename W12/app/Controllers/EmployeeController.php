<?php

namespace App\Controllers;

use App\Models\EmployeeModel;

class EmployeeController extends BaseController
{
    protected EmployeeModel $employeeModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
    }

    public function index()
    {
        return view('admin/employees/index', [
            'title'       => 'Employee Management - ShopEase',
            'active_menu' => 'employees',
            'employees'   => $this->employeeModel->orderBy('id', 'ASC')->findAll(),
        ]);
    }

    public function create()
    {
        return view('admin/employees/form', [
            'title'       => 'Add New Employee - ShopEase',
            'active_menu' => 'employees',
            'action'      => base_url('admin/employees/store'),
            'employee'    => null,
        ]);
    }

    public function store()
    {
        $rules = [
            'employee_code' => 'required|is_unique[employees.employee_code]|max_length[30]',
            'name'          => 'required|min_length[2]|max_length[120]',
            'email'         => 'required|valid_email|is_unique[employees.email]|max_length[120]',
            'position'      => 'required|max_length[100]',
            'status'        => 'required|in_list[Active,Inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $hireDate = $this->request->getPost('hire_date');
        $this->employeeModel->insert([
            'employee_code' => trim((string) $this->request->getPost('employee_code')),
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => trim((string) $this->request->getPost('email')),
            'phone'         => trim((string) $this->request->getPost('phone')),
            'position'      => trim((string) $this->request->getPost('position')),
            'address'       => trim((string) $this->request->getPost('address')),
            'hire_date'     => $hireDate ?: null,
            'status'        => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/employees')->with('success', 'Data karyawan berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $employee = $this->employeeModel->find($id);
        if (! $employee) {
            return redirect()->to('/admin/employees')->with('error', 'Data karyawan tidak ditemukan.');
        }

        return view('admin/employees/form', [
            'title'       => 'Edit Employee - ShopEase',
            'active_menu' => 'employees',
            'action'      => base_url('admin/employees/update/' . $id),
            'employee'    => $employee,
        ]);
    }

    public function update($id)
    {
        $employee = $this->employeeModel->find($id);
        if (! $employee) {
            return redirect()->to('/admin/employees')->with('error', 'Data karyawan tidak ditemukan.');
        }

        $rules = [
            'employee_code' => "required|is_unique[employees.employee_code,id,{$id}]|max_length[30]",
            'name'          => 'required|min_length[2]|max_length[120]',
            'email'         => "required|valid_email|is_unique[employees.email,id,{$id}]|max_length[120]",
            'position'      => 'required|max_length[100]',
            'status'        => 'required|in_list[Active,Inactive]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $hireDate = $this->request->getPost('hire_date');
        $this->employeeModel->update($id, [
            'employee_code' => trim((string) $this->request->getPost('employee_code')),
            'name'          => trim((string) $this->request->getPost('name')),
            'email'         => trim((string) $this->request->getPost('email')),
            'phone'         => trim((string) $this->request->getPost('phone')),
            'position'      => trim((string) $this->request->getPost('position')),
            'address'       => trim((string) $this->request->getPost('address')),
            'hire_date'     => $hireDate ?: null,
            'status'        => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/employees')->with('success', 'Data karyawan berhasil diperbarui!');
    }

    public function delete($id)
    {
        $this->employeeModel->delete($id);
        return redirect()->to('/admin/employees')->with('success', 'Data karyawan berhasil dihapus!');
    }
}

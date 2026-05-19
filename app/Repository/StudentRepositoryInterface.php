<?php
namespace App\Repository;

interface StudentRepositoryInterface{

    public function Get_students();

    public function create_student();
    public function Get_classrooms($id);
    public function Get_Sections($id);
    public function Store_student($request);

    public function edit_student($id);

    public function Update_student($request);

    public function delete_student($request);

    public function Show_Sections($id);

    public function Upload_attachment($request);

    public function Download_attachment($studentsname,$filename);

    public function Delete_attachment($request);






}

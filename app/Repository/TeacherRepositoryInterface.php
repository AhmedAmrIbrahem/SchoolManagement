<?php
namespace App\Repository;

interface TeacherRepositoryInterface{

    public function getAllTeachers();

    public function Getspecialization();

    public function GetGender();

    public function StoreTeacher($request);

    public function DeleteTeacher($request);

    public function editTeacher($id);

    public function UpdateTeachers($request);

}

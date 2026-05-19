<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * App\Models\Classroom
 *
 * @property int $id
 * @property array $name_classroom
 * @property int $grade_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Grade $grade
 * @property-read mixed $translations
 * @method static \Illuminate\Database\Eloquent\Builder|Classroom newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Classroom newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Classroom query()
 * @method static \Illuminate\Database\Eloquent\Builder|Classroom whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Classroom whereGradeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Classroom whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Classroom whereJsonContainsLocale(string $column, string $locale, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Classroom whereJsonContainsLocales(string $column, array $locales, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Classroom whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Classroom whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Classroom whereNameClassroom($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Classroom whereUpdatedAt($value)
 */
	class Classroom extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Gender
 *
 * @property int $id
 * @property array $Name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $translations
 * @method static \Illuminate\Database\Eloquent\Builder|Gender newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Gender newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Gender query()
 * @method static \Illuminate\Database\Eloquent\Builder|Gender whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gender whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gender whereJsonContainsLocale(string $column, string $locale, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Gender whereJsonContainsLocales(string $column, array $locales, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Gender whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Gender whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Gender whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Gender whereUpdatedAt($value)
 */
	class Gender extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Grade
 *
 * @property int $id
 * @property array $name
 * @property string|null $notes
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Section> $Sections
 * @property-read int|null $sections_count
 * @property-read mixed $translations
 * @method static \Illuminate\Database\Eloquent\Builder|Grade newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Grade newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Grade query()
 * @method static \Illuminate\Database\Eloquent\Builder|Grade whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Grade whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Grade whereJsonContainsLocale(string $column, string $locale, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Grade whereJsonContainsLocales(string $column, array $locales, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Grade whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Grade whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Grade whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Grade whereNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Grade whereUpdatedAt($value)
 */
	class Grade extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Image
 *
 * @property int $id
 * @property string $filename
 * @property int $imageable_id
 * @property string $imageable_type
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Model|\Eloquent $imageable
 * @method static \Illuminate\Database\Eloquent\Builder|Image newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Image newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Image query()
 * @method static \Illuminate\Database\Eloquent\Builder|Image whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Image whereFilename($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Image whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Image whereImageableId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Image whereImageableType($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Image whereUpdatedAt($value)
 */
	class Image extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Nationalitie
 *
 * @property int $id
 * @property array $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $translations
 * @method static \Illuminate\Database\Eloquent\Builder|Nationalitie newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Nationalitie newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Nationalitie query()
 * @method static \Illuminate\Database\Eloquent\Builder|Nationalitie whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Nationalitie whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Nationalitie whereJsonContainsLocale(string $column, string $locale, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Nationalitie whereJsonContainsLocales(string $column, array $locales, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Nationalitie whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Nationalitie whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Nationalitie whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Nationalitie whereUpdatedAt($value)
 */
	class Nationalitie extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\ParentAttachment
 *
 * @property int $id
 * @property string $file_name
 * @property int $parent_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|ParentAttachment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ParentAttachment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|ParentAttachment query()
 * @method static \Illuminate\Database\Eloquent\Builder|ParentAttachment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ParentAttachment whereFileName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ParentAttachment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ParentAttachment whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|ParentAttachment whereUpdatedAt($value)
 */
	class ParentAttachment extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Parents
 *
 * @property int $id
 * @property string $email
 * @property string $password
 * @property array $Name_Father
 * @property string $National_ID_Father
 * @property string $Passport_ID_Father
 * @property string $Phone_Father
 * @property array $Job_Father
 * @property int $Nationality_Father_id
 * @property int $Blood_Type_Father_id
 * @property int $Religion_Father_id
 * @property string $Address_Father
 * @property array $Name_Mother
 * @property string $National_ID_Mother
 * @property string $Passport_ID_Mother
 * @property string $Phone_Mother
 * @property array $Job_Mother
 * @property int $Nationality_Mother_id
 * @property int $Blood_Type_Mother_id
 * @property int $Religion_Mother_id
 * @property string $Address_Mother
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Image> $images
 * @property-read int|null $images_count
 * @property-read mixed $translations
 * @method static \Database\Factories\ParentFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|Parents newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Parents newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Parents query()
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereAddressFather($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereAddressMother($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereBloodTypeFatherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereBloodTypeMotherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereJobFather($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereJobMother($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereJsonContainsLocale(string $column, string $locale, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereJsonContainsLocales(string $column, array $locales, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereNameFather($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereNameMother($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereNationalIDFather($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereNationalIDMother($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereNationalityFatherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereNationalityMotherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents wherePassportIDFather($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents wherePassportIDMother($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents wherePhoneFather($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents wherePhoneMother($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereReligionFatherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereReligionMotherId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Parents whereUpdatedAt($value)
 */
	class Parents extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Religion
 *
 * @property int $id
 * @property array $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $translations
 * @method static \Illuminate\Database\Eloquent\Builder|Religion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Religion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Religion query()
 * @method static \Illuminate\Database\Eloquent\Builder|Religion whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Religion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Religion whereJsonContainsLocale(string $column, string $locale, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Religion whereJsonContainsLocales(string $column, array $locales, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Religion whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Religion whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Religion whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Religion whereUpdatedAt($value)
 */
	class Religion extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Section
 *
 * @property int $id
 * @property array $name_section
 * @property int $status
 * @property int $grade_id
 * @property int $classroom_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Grade $Grades
 * @property-read \App\Models\Classroom $classrooms
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Teacher> $teachers
 * @property-read int|null $teachers_count
 * @property-read mixed $translations
 * @method static \Illuminate\Database\Eloquent\Builder|Section newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Section newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Section query()
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereClassroomId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereGradeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereJsonContainsLocale(string $column, string $locale, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereJsonContainsLocales(string $column, array $locales, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereNameSection($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Section whereUpdatedAt($value)
 */
	class Section extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Specialization
 *
 * @property int $id
 * @property array $Name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $translations
 * @method static \Illuminate\Database\Eloquent\Builder|Specialization newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Specialization newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Specialization query()
 * @method static \Illuminate\Database\Eloquent\Builder|Specialization whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Specialization whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Specialization whereJsonContainsLocale(string $column, string $locale, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Specialization whereJsonContainsLocales(string $column, array $locales, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Specialization whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Specialization whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Specialization whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Specialization whereUpdatedAt($value)
 */
	class Specialization extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Student
 *
 * @property int $id
 * @property array $name
 * @property string $email
 * @property string $password
 * @property int $gender_id
 * @property int $nationality_id
 * @property int $blood_id
 * @property string $Date_Birth
 * @property int $Grade_id
 * @property int $Classroom_id
 * @property int $section_id
 * @property int $parent_id
 * @property string $academic_year
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Nationalitie $Nationalitie
 * @property-read \App\Models\Parents $Parents
 * @property-read \App\Models\Classroom $classroom
 * @property-read \App\Models\Gender $gender
 * @property-read \App\Models\Grade $grade
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Image> $images
 * @property-read int|null $images_count
 * @property-read \App\Models\Section $section
 * @property-read mixed $translations
 * @method static \Illuminate\Database\Eloquent\Builder|Student newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Student newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Student query()
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereAcademicYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereBloodId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereClassroomId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereDateBirth($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereGenderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereGradeId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereJsonContainsLocale(string $column, string $locale, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereJsonContainsLocales(string $column, array $locales, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereNationalityId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereSectionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Student whereUpdatedAt($value)
 */
	class Student extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Teacher
 *
 * @property int $id
 * @property string $Email
 * @property string $Password
 * @property array $Name
 * @property int $Specialization_id
 * @property int $Gender_id
 * @property string $Joining_Date
 * @property string $Address
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Gender $genders
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Section> $sections
 * @property-read int|null $sections_count
 * @property-read \App\Models\Specialization $specializations
 * @property-read mixed $translations
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher query()
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher whereGenderId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher whereJoiningDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher whereJsonContainsLocale(string $column, string $locale, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher whereJsonContainsLocales(string $column, array $locales, ?mixed $value, string $operand = '=')
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher whereLocale(string $column, string $locale)
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher whereLocales(string $column, array $locales)
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher whereSpecializationId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Teacher whereUpdatedAt($value)
 */
	class Teacher extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\Type_Blood
 *
 * @property int $id
 * @property string $name
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @method static \Illuminate\Database\Eloquent\Builder|Type_Blood newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Type_Blood newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Type_Blood query()
 * @method static \Illuminate\Database\Eloquent\Builder|Type_Blood whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Type_Blood whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Type_Blood whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Type_Blood whereUpdatedAt($value)
 */
	class Type_Blood extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\User
 *
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Laravel\Sanctum\PersonalAccessToken> $tokens
 * @property-read int|null $tokens_count
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|User query()
 * @method static \Illuminate\Database\Eloquent\Builder|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder|User whereUpdatedAt($value)
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * App\Models\promotion
 *
 * @property int $id
 * @property int $student_id
 * @property int $from_grade
 * @property int $from_Classroom
 * @property int $from_section
 * @property int $to_grade
 * @property int $to_Classroom
 * @property int $to_section
 * @property string $from_academic_year
 * @property string $to_academic_year
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Classroom $f_classroom
 * @property-read \App\Models\Grade $f_grade
 * @property-read \App\Models\Section $f_section
 * @property-read \App\Models\Student $student
 * @property-read \App\Models\Classroom $t_classroom
 * @property-read \App\Models\Grade $t_grade
 * @property-read \App\Models\Section $t_section
 * @method static \Illuminate\Database\Eloquent\Builder|promotion newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|promotion newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|promotion query()
 * @method static \Illuminate\Database\Eloquent\Builder|promotion whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder|promotion whereFromAcademicYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder|promotion whereFromClassroom($value)
 * @method static \Illuminate\Database\Eloquent\Builder|promotion whereFromGrade($value)
 * @method static \Illuminate\Database\Eloquent\Builder|promotion whereFromSection($value)
 * @method static \Illuminate\Database\Eloquent\Builder|promotion whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|promotion whereStudentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|promotion whereToAcademicYear($value)
 * @method static \Illuminate\Database\Eloquent\Builder|promotion whereToClassroom($value)
 * @method static \Illuminate\Database\Eloquent\Builder|promotion whereToGrade($value)
 * @method static \Illuminate\Database\Eloquent\Builder|promotion whereToSection($value)
 * @method static \Illuminate\Database\Eloquent\Builder|promotion whereUpdatedAt($value)
 */
	class promotion extends \Eloquent {}
}


<?php

namespace Database\Seeders;

use App\Models\TopAchieverEmployee;
use Illuminate\Database\Seeder;

class TopAchieverEmployeesSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            // ==========================================
            // Branch 1 / New Damietta List
            // ==========================================
            ['name' => 'Mohamed Adel Rady Mohamed', 'department' => 'Management', 'job_title' => 'Branch Manager', 'branch' => 'Damietta'],
            ['name' => 'Nehal Amin Abdel Moneim Ali El-Din', 'department' => 'Management', 'job_title' => 'Assistant Branch Manager', 'branch' => 'Damietta'],

            ['name' => 'Haitham Mohamed El-Sayed Mohamed El-Borai', 'department' => 'Customer Relations & Reception', 'job_title' => 'Customer & External Relations Manager', 'branch' => 'Damietta'],
            ['name' => 'Hagar Ibrahim Ahmed Ibrahim Selim', 'department' => 'Customer Relations & Reception', 'job_title' => 'Senior Broker Relation Specialist', 'branch' => 'Damietta'],
            ['name' => 'Aya Mohamed Mostafa Abdel Qader', 'department' => 'Customer Relations & Reception', 'job_title' => 'Reception', 'branch' => 'Damietta'],
            ['name' => 'Rahma El-Sayed El-Sayed Abbas Laban', 'department' => 'Customer Relations & Reception', 'job_title' => 'Reception', 'branch' => 'Damietta'],

            ['name' => 'Khaled Ahmed Abdel Hamid El-Sokhaily', 'department' => 'Human Resources', 'job_title' => 'HR Generalist', 'branch' => 'Damietta'],

            ['name' => 'Amira Wad Ahmed Shaaban', 'department' => 'Legal Affairs', 'job_title' => 'Legal Affairs', 'branch' => 'Damietta'],
            ['name' => 'Noura Yasser Samir Ragab Karim El-Din', 'department' => 'Legal Affairs', 'job_title' => 'Legal Affairs', 'branch' => 'Damietta'],

            ['name' => 'Mohamed Hussein El-Morsy Ibrahim', 'department' => 'Accounting & Finance', 'job_title' => 'General Accountant', 'branch' => 'Damietta'],
            ['name' => 'Shahd Ahmed Ali Ahmed Mohamed', 'department' => 'Operations', 'job_title' => 'CRM Admin', 'branch' => 'Damietta'],

            ['name' => 'Mohamed Sadek Omran Sadek', 'department' => 'Sales', 'job_title' => 'Sales Manager', 'branch' => 'Damietta'],
            ['name' => 'Mai Saad Saad Kosseiba', 'department' => 'Sales', 'job_title' => 'Team Leader', 'branch' => 'Damietta'],
            ['name' => 'Aya Abdel Mohsen Saad Abdel Mohsen Baraka', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Ahmed Ibrahim Mohamed Abdou', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Abdel Aziz Fekry Mahmoud Mohamed Mohamed Ibrahim Emasha', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Seif Ahmed Samir El-Bayoumy', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Nada Mohamed Ali Ismail El-Shafey', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Shaimaa Shalaby Okal Siam', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Menna Allah Ahmed Abu Gomaa', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Donia Nasser Abdel Rahman Mohamed Badawy', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Mohamed Ibrahim Abdel Qader Mohamed Abdel Khalek', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Mohamed Gaber Mohamed Talba Mohamed El-Naggar', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Salma Mahmoud El-Meligy Ahmed', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Somaya Abdou Shaaban El-Sherbiny', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Hesham Mohamed Mahmoud Ahmed Allam', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Shorouk Ezz El-Din Mohamed Gaafar', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Ziad Sabry Sabry El-Breshy', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Khaled Mohamed Mohamed Khalifa', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Hagar Hesham Ali Ali Habib', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Mosaab Mohamed Nabil Mahmoud', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Shorouk Ragab Hassanein Hassanein El-Gharbawy', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Marina Sami Farag Rizkallah', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Mahmoud Shaaban Mohamed Warda', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Damietta'],
            ['name' => 'Tasneem Mohamed Ahmed El-Morsy El-Nogeiry', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Damietta'],
            ['name' => 'Ibrahim Ahmed Ibrahim Antar', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Damietta'],
            ['name' => 'Mohamed Nabih Helmy Nabih Hassan', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Damietta'],
            ['name' => 'Sama El-Islam Ayman Mounir Nosair', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Damietta'],
            ['name' => 'Nevine Mohamed Ibrahim El-Azab', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Damietta'],

            ['name' => 'Mona Fawzy Doreish Abdel Salam', 'department' => 'Support Services', 'job_title' => 'Hospitality', 'branch' => 'Damietta'],
            ['name' => 'Moneim Mostafa Mokhtar El-Khayat', 'department' => 'Support Services', 'job_title' => 'Cleaning', 'branch' => 'Damietta'],
            ['name' => 'Sabry Mohamed Ali El-Metwally', 'department' => 'Support Services', 'job_title' => 'Hospitality', 'branch' => 'Damietta'],
            ['name' => 'Sadia Mamdouh Ahmed Ali Badawy', 'department' => 'Support Services', 'job_title' => 'Cleaning', 'branch' => 'Damietta'],
            ['name' => 'Noura Abdel Nasser Abdel Razek Mohamed', 'department' => 'Support Services', 'job_title' => 'Hospitality', 'branch' => 'Damietta'],

            // ==========================================
            // Head Office / Main Branch List
            // ==========================================
            ['name' => 'Basant Mohamed Maher El-Fanagily', 'department' => 'Human Resources', 'job_title' => 'HR Manager', 'branch' => 'Head Office'],

            ['name' => 'Hossam Hussein El-Morsy Ibrahim', 'department' => 'Legal Affairs', 'job_title' => 'Legal Affairs Manager', 'branch' => 'Head Office'],
            ['name' => 'Rania Hamdy Abdel Aziz Ibrahim Mariah', 'department' => 'Legal Affairs', 'job_title' => 'Legal Affairs Officer', 'branch' => 'Head Office'],
            ['name' => 'Mariam Tamer El-Sayed Ahmed El-Saeed Abdel Rahman', 'department' => 'Legal Affairs', 'job_title' => 'Legal Affairs Officer', 'branch' => 'Head Office'],
            ['name' => 'Rozan Mohamed Abdel Magid Salem', 'department' => 'Legal Affairs', 'job_title' => 'Legal Affairs Officer', 'branch' => 'Head Office'],

            ['name' => 'Fathy Mohamed Abdel Ghaffar Nada', 'department' => 'Accounting & Finance', 'job_title' => 'Financial Manager', 'branch' => 'Head Office'],
            ['name' => 'Ahmed Abdel Wahab Mohamed Abdou Saleh', 'department' => 'Accounting & Finance', 'job_title' => 'General Accountant', 'branch' => 'Head Office'],
            ['name' => 'Hesham Taher Mohamed Farid El-Gharab', 'department' => 'Accounting & Finance', 'job_title' => 'Accountant', 'branch' => 'Head Office'],
            ['name' => 'Ahmed Mohamed Mohamed Yehia Hassan', 'department' => 'Accounting & Finance', 'job_title' => 'Accountant', 'branch' => 'Head Office'],
            ['name' => 'Mohamed Nagy Hosny Hassan', 'department' => 'Accounting & Finance', 'job_title' => 'Purchasing', 'branch' => 'Head Office'],
            ['name' => 'Ziad Bassiouny El-Sayed Abdel Gayed Abu Hassan', 'department' => 'Accounting & Finance', 'job_title' => 'Accountant', 'branch' => 'Head Office'],
            ['name' => 'Nermin Abdel Moneim Mohamed Abdel Raouf', 'department' => 'Accounting & Finance', 'job_title' => 'Accountant', 'branch' => 'Head Office'],
            ['name' => 'Rawan Walid Rabie Mohamed Abdel Latif', 'department' => 'Accounting & Finance', 'job_title' => 'Accountant', 'branch' => 'Head Office'],
            ['name' => 'Dina Ashraf Mohamed El-Azab', 'department' => 'Accounting & Finance', 'job_title' => 'Accountant', 'branch' => 'Head Office'],

            ['name' => 'Alyaa Adel Abdel Halim Khalil', 'department' => 'Operations', 'job_title' => 'Head of Operation', 'branch' => 'Head Office'],
            ['name' => 'Amany Mohamed Abdel Aziz Mohamed', 'department' => 'Operations', 'job_title' => 'Sales Admin', 'branch' => 'Head Office'],
            ['name' => 'Zahwa Tarek El-Sherbiny', 'department' => 'Operations', 'job_title' => 'Sales Admin', 'branch' => 'Head Office'],
            ['name' => 'Jannah Ahmed Ali El-Farana', 'department' => 'Operations', 'job_title' => 'Quality Control', 'branch' => 'Head Office'],

            ['name' => 'Khaled Mahmoud Mahmoud El-Bahaey', 'department' => 'Marketing', 'job_title' => 'Marketing Manager', 'branch' => 'Head Office'],
            ['name' => 'Omar El-Nomairy Omar Ahmed Ali Mandour', 'department' => 'Marketing', 'job_title' => 'Creative Director', 'branch' => 'Head Office'],
            ['name' => 'Mai Shehata Kamal Hamed Hamed El-Borollosy', 'department' => 'Marketing', 'job_title' => 'Web Developer', 'branch' => 'Head Office'],
            ['name' => 'Rawan Samir Ibrahim El-Desouky', 'department' => 'Marketing', 'job_title' => 'Social Media Specialist', 'branch' => 'Head Office'],
            ['name' => 'Jannat El-Saeed Ibrahim El-Sayed Eid', 'department' => 'Marketing', 'job_title' => 'Moderator - Trainee', 'branch' => 'Head Office'],
            ['name' => 'Shaimaa Mamdouh Mohamed El-Mougy Zayed', 'department' => 'Marketing', 'job_title' => 'Copywriter', 'branch' => 'Head Office'],
            ['name' => 'Osman Sherif Osman Mohamed El-Leithy Taha', 'department' => 'Marketing', 'job_title' => 'Media Head', 'branch' => 'Head Office'],
            ['name' => 'Abdel Rahman El-Sayed El-Mowafy Abu El-Wafa', 'department' => 'Marketing', 'job_title' => 'Graphic Designer', 'branch' => 'Head Office'],

            ['name' => 'Ahmed Mahmoud Ragab El-Ghobary', 'department' => 'Sales', 'job_title' => 'Sales Director', 'branch' => 'Head Office'],
            ['name' => 'Dina Ahmed Mohamed Abdel Aziz El-Beshbeshy', 'department' => 'Sales', 'job_title' => 'Branch Manager - Site', 'branch' => 'Head Office'],
            ['name' => 'Mohamed Qadry Fathy Shaaban', 'department' => 'Sales', 'job_title' => 'Sales Supervisor', 'branch' => 'Head Office'],
            ['name' => 'Hadeer Salah El-Din Ali Serhan', 'department' => 'Sales', 'job_title' => 'Team Leader', 'branch' => 'Head Office'],
            ['name' => 'Khaled Mohamed Raafat Mohamed', 'department' => 'Sales', 'job_title' => 'Team Leader', 'branch' => 'Head Office'],
            ['name' => 'Fares Hassan El-Sherbiny Borham', 'department' => 'Sales', 'job_title' => 'Team Leader', 'branch' => 'Head Office'],
            ['name' => 'Abdullah Atiyya El-Metwally Gomaa', 'department' => 'Sales', 'job_title' => 'Team Leader', 'branch' => 'Head Office'],
            ['name' => 'Safa Hosny Abdou Abu Rezza', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Asmaa Mohamed Saber Awadham', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Noura Mohamed El-Sayed Soliman', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Basem Ashraf Mahmoud El-Sayed Zidan', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Mohamed Abd Rabbo Ibrahim Mahmoud Marey', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Mawadda Hany Ali Sadat Hassan', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Khaled Essam Mohamed Abu Qora', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Rawan Yasser Taha Ragab', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Rahma Asaad Ahmed Shata', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Jannat Mohamed Abdel Aziz El-Badawy', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Mahmoud Mohamed Ahmed Ali Ghanem', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Ahmed Walid Mokhtar Mokhtar El-Awadly', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Raneen Wael Abdou Ali Gad Allah', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Haneen Mohamed Rabie Mohamed Hassan', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Ahmed Reda Ahmed Mohamed El-Sodda', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Mahmoud Saleh Saleh Mohamed Shoaib', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Ahmed Salama Mostafa El-Sayyad', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Ahmed Wasim Ibrahim Abdel Aziz', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Dalia Mounir Abdou Ahmed Hammam', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Hussein Ashraf Hussein Abdullah', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Heba Hosny Sobeih Nada Farah', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Donia Mohamed Kamal Hamed El-Borollosy', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Head Office'],
            ['name' => 'Samira Salah Mohamed Fawzy El-Agrody', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Head Office'],
            ['name' => 'Basma Abdel Aziz Mohamed El-Sheikh', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Head Office'],
            ['name' => 'Mariam Mohamed Ibrahim Ibrahim Gonaidy', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Head Office'],
            ['name' => 'Ahmed Mohamed Mohamed Shabara', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Head Office'],
            ['name' => 'Farid Ahmed Ibrahim Eid', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Head Office'],
            ['name' => 'Malak Shehata Kamal Hamed Hamed El-Borollosy', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Head Office'],
            ['name' => 'Abeer Mahmoud Mohamed Ahmed El-Feqy', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Head Office'],
            ['name' => 'Naglaa El-Sayed El-Sayed Ramadan Hegazy', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Head Office'],

            ['name' => 'Yasmin Walaa Saad Mahmoud El-Danagawy', 'department' => 'Customer Relations & Reception', 'job_title' => 'Receptionist', 'branch' => 'Head Office'],

            ['name' => 'Fatma Kamal Hassan Zaatar', 'department' => 'Support Services', 'job_title' => 'Office Girl', 'branch' => 'Head Office'],
            ['name' => 'Nesma Tawakkol Kamel Salim', 'department' => 'Support Services', 'job_title' => 'Office Girl', 'branch' => 'Head Office'],
            ['name' => 'Doaa Mahmoud Mahfouz Abdel Hady', 'department' => 'Support Services', 'job_title' => 'Office Girl', 'branch' => 'Head Office'],
            ['name' => 'Menna Yasser Awad Abdel Hamid El-Sharawy', 'department' => 'Support Services', 'job_title' => 'Office Girl', 'branch' => 'Head Office'],

            ['name' => 'Osama Khaled Youssef El-Biyya', 'department' => 'Engineering & Tech', 'job_title' => 'IT - Outsource', 'branch' => 'Head Office'],
            ['name' => 'Norhan Wael Salah El-Din Ali', 'department' => 'Engineering & Tech', 'job_title' => 'Architect Engineer', 'branch' => 'Head Office'],

            ['name' => 'Engham Mahmoud Sayed Abdel Shafy Aisha', 'department' => 'Support Services', 'job_title' => 'File Manager', 'branch' => 'Head Office'],
            ['name' => 'Magdy Mohamed Mohamed Yehia', 'department' => 'Support Services', 'job_title' => 'Driver', 'branch' => 'Head Office'],

            // ==========================================
            // Mansoura Branch List
            // ==========================================
            ['name' => 'Islam Abed Ibrahim Ali El-Sayed', 'department' => 'Sales', 'job_title' => 'Sales Manager', 'branch' => 'Mansoura'],
            ['name' => 'Esraa Mohamed Ali El-Merghany Metwally', 'department' => 'Sales', 'job_title' => 'Sales Admin', 'branch' => 'Mansoura'],
            ['name' => 'Emad El-Din Mahmoud El-Sayed Mohamed Ahmed Darwish', 'department' => 'Sales', 'job_title' => 'Sales Supervisor', 'branch' => 'Mansoura'],
            ['name' => 'Ahmed Nashaat Saad Mohamed', 'department' => 'Sales', 'job_title' => 'Sales Supervisor', 'branch' => 'Mansoura'],
            ['name' => 'Kamal Ahmed Mohamed Abu El-Nasr Kamal Zayed', 'department' => 'Sales', 'job_title' => 'Team Leader', 'branch' => 'Mansoura'],
            ['name' => 'Hadeer El-Awady Mahmoud El-Awady Borham', 'department' => 'Sales', 'job_title' => 'Team Leader', 'branch' => 'Mansoura'],
            ['name' => 'Shaimaa Kamal Fathy Ibrahim', 'department' => 'Sales', 'job_title' => 'Team Leader', 'branch' => 'Mansoura'],
            ['name' => 'Rania Salah Abdel Raouf Zahran', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Heba Mohamed Shawky El-Baz Mohamed', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Amal Awad Mohamed Abdel Nabi Awad', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Maya Adel Anwar Ahmed Zidan', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Mohamed Reda Mosailhy El-Sayed', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Abdel Rahman Khaled Hussein Hafez Hassan', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Manar Mokhtar Abdel Halim Awad', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Mohamed Mostafa Saad Mohamed Balat', 'department' => 'Sales', 'job_title' => 'Senior Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Fatma El-Zahraa Farag Helal Farag Abu El-Wafa', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Gamal Mohamed Zaki El-Sherbiny Mahmoud', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Haidy Mohamed El-Sayed Mohamed El-Sudany', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Yasmin Gamal Mohamed Abdel Aziz Elewa', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Norhan Sabry Belal Mohamed El-Meniawy', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Sama Ramadan Khalifa Mohamed Saad', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Ahmed Ragab Abdel Bary El-Sayed Salem', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Amira Hosny Hassan El-Bayoumy Mohamed', 'department' => 'Sales', 'job_title' => 'Property Consultant', 'branch' => 'Mansoura'],
            ['name' => 'Nada Mohamed Borham Abdel Gawad', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Mansoura'],
            ['name' => 'Norhan Mostafa Mohamed Mostafa Mohamed', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Mansoura'],
            ['name' => 'Sahar Mahmoud Mohamed Soliman Soliman', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Mansoura'],
            ['name' => 'Aya Amr Mohamed Farag Abdel Aziz', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Mansoura'],
            ['name' => 'Mohamed Ashraf Arafat Ahmed Arafat', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Mansoura'],
            ['name' => 'Abdel Rahman Ahmed Hanafy Mahmoud Ibrahim', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Mansoura'],
            ['name' => 'Ibrahim Mohamed Mohamed Abdel Moneim El-Baz', 'department' => 'Sales', 'job_title' => 'Sales Advisor', 'branch' => 'Mansoura'],

            ['name' => 'Mohamed Essam El-Sayed Raslan', 'department' => 'Human Resources', 'job_title' => 'HR Specialist', 'branch' => 'Mansoura'],

            ['name' => 'Ahmed Salah Mohamed Fawzy Abdel Muttalib', 'department' => 'Legal Affairs', 'job_title' => 'Legal Affairs Employee', 'branch' => 'Mansoura'],
            ['name' => 'Radwa Emad Abdel Rahman Madkour', 'department' => 'Legal Affairs', 'job_title' => 'Legal Affairs Employee', 'branch' => 'Mansoura'],

            ['name' => 'Arwa Ahmed Saad El-Saeed Eissa', 'department' => 'Accounting & Finance', 'job_title' => 'Accountant', 'branch' => 'Mansoura'],
            ['name' => 'Esraa Ahmed Ezzat Mogahed Mahmoud', 'department' => 'Accounting & Finance', 'job_title' => 'Treasurer', 'branch' => 'Mansoura'],

            ['name' => 'Mohamed Hesham Mohamed Shams El-Din', 'department' => 'Engineering & Tech', 'job_title' => 'Engineer', 'branch' => 'Mansoura'],

            ['name' => 'Nermin Ashraf Wagih Hussein Bassiouny', 'department' => 'Support Services', 'job_title' => 'Buffet', 'branch' => 'Mansoura'],
            ['name' => 'Hagar Mahmoud Talba Talba', 'department' => 'Support Services', 'job_title' => 'Buffet', 'branch' => 'Mansoura'],
            ['name' => 'Fatma Mokhtar El-Borai Abdel Azim', 'department' => 'Support Services', 'job_title' => 'Buffet', 'branch' => 'Mansoura'],
        ];

        foreach ($employees as $emp) {
            TopAchieverEmployee::firstOrCreate(
                [
                    'name' => $emp['name'],
                    'department' => $emp['department'],
                ],
                [
                    'job_title' => $emp['job_title'],
                    'branch' => $emp['branch'],
                    'is_active' => true,
                ]
            );
        }
    }
}

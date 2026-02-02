<?php
class HomeController extends Controller
{
    public function index()
    {
        $courseModel = new Course();
        $featuredCourses = $courseModel->getAllPublished(6); // 6 khóa nổi bật

        $this->view('home', [
            'featuredCourses' => $featuredCourses
        ]);
    }
}

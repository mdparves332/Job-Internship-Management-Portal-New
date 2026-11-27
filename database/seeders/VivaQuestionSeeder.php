<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\VivaQuestion;
class VivaQuestionSeeder extends Seeder
{
    public function run(): void
    {
        $questions = [

            'Personal Introduction' => [
                'Tell me about yourself.',
                'What are your greatest strengths?',
                'What is one weakness you are working to improve?',
                'How would your friends describe you?',
                'What motivates you to work hard?',
                'What are your main academic achievements?',
                'What skills make you suitable for this position?',
                'How do you introduce yourself in a professional environment?',
                'What accomplishment are you most proud of?',
                'Why should we consider you for this opportunity?',
            ],

            'Communication Skills' => [
                'What does effective communication mean to you?',
                'How do you communicate with someone who disagrees with you?',
                'How would you explain a complex idea to a beginner?',
                'Why are listening skills important in the workplace?',
                'How do you handle misunderstandings with colleagues?',
                'What makes a professional email effective?',
                'How would you communicate bad news to your team?',
                'How do you improve your presentation skills?',
                'What is the importance of body language in communication?',
                'How would you handle a difficult conversation with a colleague?',
            ],

            'HR and Behavioral Questions' => [
                'Why do you want to work for our company?',
                'Where do you see yourself in five years?',
                'How do you handle pressure at work?',
                'Describe a challenging situation you have faced.',
                'How do you respond to constructive feedback?',
                'What does professionalism mean to you?',
                'How do you manage multiple responsibilities?',
                'What kind of work environment helps you perform well?',
                'How do you handle unexpected changes?',
                'What are your expectations from your first job?',
            ],

            'Teamwork and Leadership' => [
                'What does teamwork mean to you?',
                'Describe your experience working in a team.',
                'How do you handle conflicts between team members?',
                'What qualities make a good team leader?',
                'How would you motivate an unmotivated team member?',
                'How do you contribute to a team project?',
                'What would you do if a team member missed a deadline?',
                'How do you handle different opinions in a team?',
                'Can a good team member become a good leader? Explain.',
                'Why is collaboration important in an organization?',
            ],

            'Problem Solving and Decision Making' => [
                'How do you approach a difficult problem?',
                'Describe a problem you solved successfully.',
                'How do you make decisions under pressure?',
                'What would you do if you made a mistake at work?',
                'How do you identify the root cause of a problem?',
                'What would you do if you did not know how to complete a task?',
                'How do you prioritize problems?',
                'Why is critical thinking important in business?',
                'How do you evaluate different possible solutions?',
                'What would you do if your solution did not work?',
            ],

            'Corporate Etiquette' => [
                'What is corporate etiquette?',
                'Why is punctuality important in professional life?',
                'How should you behave in a formal meeting?',
                'What is the importance of workplace discipline?',
                'How do you maintain a professional attitude?',
                'Why should employees respect workplace policies?',
                'How should you respond to a professional email?',
                'What is the importance of proper workplace attire?',
                'How do you maintain professionalism when working remotely?',
                'Why is respecting colleagues important?',
            ],

            'Career Goals and Motivation' => [
                'Why did you choose your field of study?',
                'What are your short-term career goals?',
                'What are your long-term career goals?',
                'How do you plan to develop your professional skills?',
                'What type of role do you want to pursue in the future?',
                'How do you stay updated with industry trends?',
                'What does career success mean to you?',
                'Which professional skill would you like to improve?',
                'Are you interested in learning new technologies?',
                'How will this opportunity help your career?',
            ],

            'Workplace Situations' => [
                'What would you do if you received an urgent task?',
                'How would you handle a disagreement with your manager?',
                'What would you do if you could not meet a deadline?',
                'How would you manage an unhappy customer?',
                'What would you do if you noticed an error in a report?',
                'How would you adapt to a new team?',
                'What would you do if you had several tasks with the same deadline?',
                'How would you respond to a sudden change in project requirements?',
                'What would you do if you received unclear instructions?',
                'How would you maintain productivity while working remotely?',
            ],

            'Professional Ethics' => [
                'What does workplace integrity mean?',
                'Why is confidentiality important in an organization?',
                'What would you do if you noticed unethical behavior?',
                'Why should employees take responsibility for their actions?',
                'How do honesty and transparency build workplace trust?',
                'What is a conflict of interest?',
                'Why is respecting company information important?',
                'How would you handle a situation involving unfair treatment?',
                'Why should professional commitments be honored?',
                'What does accountability mean in corporate life?',
            ],

            'General Corporate Knowledge' => [
                'What is the difference between a CEO and a manager?',
                'What is Human Resource Management?',
                'What is the purpose of a company mission statement?',
                'What is the difference between a job and an internship?',
                'What is a performance appraisal?',
                'Why do companies conduct employee training?',
                'What is the purpose of a business meeting?',
                'What is customer relationship management?',
                'Why is teamwork important for organizational success?',
                'What is the role of technology in modern business?',
            ],
        ];

        foreach ($questions as $category => $categoryQuestions) {
            foreach ($categoryQuestions as $question) {
                VivaQuestion::firstOrCreate(
                    ['question' => $question],
                    [
                        'category' => $category,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}

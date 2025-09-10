<?php
namespace local_incomplete_reminder\task;

defined('MOODLE_INTERNAL') || die();

require_once($CFG->libdir.'/completionlib.php');

class send_reminders extends \core\task\scheduled_task {

    public function get_name() {
        return get_string('pluginname', 'local_incomplete_reminder');
    }

    public function execute() {
        global $DB;

        $now = time();
        $courses = $DB->get_records('course', ['visible' => 1]);

        foreach ($courses as $course) {
            if ($course->id == 1) continue; // Skip front page

            $context = \context_course::instance($course->id);
            $users = get_enrolled_users($context);

            foreach ($users as $user) {
                $completion = new \completion_info($course);

                if (!$completion->is_enabled()) {
                    continue;
                }

                $cinfo = $completion->get_data($user, true);
                if ($cinfo->timeenrolled && !$cinfo->timecompleted) {
                    $days = ($now - $cinfo->timeenrolled) / 86400;
                    if ($days >= 1) {
                        // Send email
                        $subject = "Reminder: Incomplete course - {$course->fullname}";
                        $message = "Dear {$user->firstname},\n\nYou have not yet completed your course "{$course->fullname}".\nPlease log in and finish it as soon as possible.\n\nThanks.";

                        $eventdata = new \core\message\message();
                        $eventdata->component         = 'local_incomplete_reminder';
                        $eventdata->name              = 'reminder';
                        $eventdata->userfrom          = \core_user::get_noreply_user();
                        $eventdata->userto            = $user;
                        $eventdata->subject           = $subject;
                        $eventdata->fullmessage       = $message;
                        $eventdata->fullmessageformat = FORMAT_PLAIN;
                        $eventdata->fullmessagehtml   = nl2br($message);
                        $eventdata->smallmessage      = '';
                        $eventdata->notification      = 1;

                        message_send($eventdata);
                    }
                }
            }
        }
    }
}

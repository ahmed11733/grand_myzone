<?php

namespace App\Services;

use App\Models\Notification as NotificationModel;

class Notification
{
    /**
     * Send notification to a single user (matches old External/Notification signature)
     * @param $type
     * @param $user_id
     * @param $action_by_id
     * @param $advertisement_id
     * @param $title
     * @param $body
     * @param null $comment_id
     * @param null $message_id
     * @return void
     */
    public static function notify(
        $type, $user_id, $action_by_id, $advertisement_id, $title, $body, $comment_id = null, $message_id = null
    ): void
    {
        NotificationModel::create([
            'type'              => $type,
            'user_id'           => (int)$user_id,
            'action_by_id'      => $action_by_id != null ? (int)$action_by_id : null,
            'advertisement_id'  => $advertisement_id,
            'comment_id'        => $comment_id,
            'message_id'        => $message_id,
            'text'              => $body
        ]);

        $data = [
            'notify_type' => $type,
            'target_id'   => (int)$advertisement_id,
            'title'       => $title,
            'body'        => $body,
            'sound'       => 'default',
        ];

        NotifyTo::send('users', $user_id, $data);
    }

    /**
     * Send notification to multiple users
     * @param $type
     * @param array $users_id
     * @param $action_by_id
     * @param $advertisement_id
     * @param $title
     * @param $body
     * @param null $comment_id
     * @param null $message_id
     * @return void
     */
    public static function notifyMany(
        $type, array $users_id, $action_by_id, $advertisement_id, $title, $body, $comment_id = null, $message_id = null
    ): void
    {
        foreach ($users_id as $user_id) {
            self::notify($type, $user_id, $action_by_id, $advertisement_id, $title, $body, $comment_id, $message_id);
        }
    }

    /**
     * Send notification to an interest group (all users, drivers, etc.)
     * @param $interest
     * @param $title
     * @param $body
     * @return void
     */
    public static function notifyFor($interest, $title, $body): void
    {
        $data = [
            'type'      => $interest,
            'target_id' => 0,
            'title'     => $title,
            'body'      => $body,
            'sound'     => 'default',
        ];

        NotifyFor::send($interest, $data);
    }
}

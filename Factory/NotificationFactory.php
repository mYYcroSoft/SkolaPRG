	<?php

interface Notification {
	public function send(): string;
}


class EmailNotification implements Notification {
	public function send(): string
	{
		return "Email odeslán.";
	}
}

class SMSNotification implements Notification {
	public function send(): string
	{
		return "SMS odeslána.";
	}
}

class PushNotification implements Notification {
	public function send(): string
	{
		return "Push notifikace odeslána.";
	}
}


class NotificationFactory 
{
	public static function create(string $type): Notification
	{
		return match($type)
		{
			'email' => new EmailNotification(),
			'sms' => new SMSNotification(),
			'push' => new PushNotification(),
			default => throw new Exception("Neznámý typ notifikace"),
		};
	}
}


$notification = NotificationFactory::create('sms');
echo $notification->send();
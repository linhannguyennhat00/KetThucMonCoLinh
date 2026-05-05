<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Contact;
use Illuminate\Support\Facades\Mail;
use App\Mail\ReplyContactMail;

class AdminContactController extends Controller
{
    public function getList()
    {
        $contacts = Contact::orderBy('created_at', 'desc')->get();
        return view('admin.contact.list', compact('contacts'));
    }

    public function getReply($id)
    {
        $contact = Contact::findOrFail($id);
        return view('admin.contact.reply', compact('contact'));
    }

    public function postReply(Request $request, $id)
    {
        $request->validate([
            'reply_message' => 'required|string'
        ], [
            'reply_message.required' => 'Vui lòng nhập nội dung phản hồi'
        ]);

        $contact = Contact::findOrFail($id);
        $replyMessage = $request->reply_message;

        // Gửi email
        Mail::to($contact->email)->send(new ReplyContactMail($contact, $replyMessage));

        // Cập nhật database
        $contact->status = 'replied';
        $contact->admin_reply = $replyMessage;
        $contact->save();

        return redirect()->route('admin.contactList')->with('thongbao', 'Đã gửi phản hồi thành công!');
    }

    public function getDelete($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->delete();
        return redirect()->route('admin.contactList')->with('thongbao', 'Đã xóa liên hệ!');
    }
}

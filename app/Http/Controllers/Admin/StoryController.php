<?php

namespace App\Http\Controllers\Admin;

use App\DataTables\StoriesDataTable;
use App\Http\Controllers\Controller;
use App\Models\Story;
use App\Services\Notification;

class StoryController extends Controller
{
    public function index(StoriesDataTable $dataTable)
    {
        $this->authorize('viewAny', Story::class);

        return $dataTable->render('admin.stories.index');
    }

    public function create()
    {
        $this->authorize('create', Story::class);

        return view('admin.stories.create');
    }

    public function store()
    {
        $this->authorize('create', Story::class);

        request()->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'file' => 'required|file|mimes:jpeg,png,jpg,gif,mp4,mov,wmv,flv,avi,ogg,qt|max:40960', // 40MB max
            'cover' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:40960',
        ]);

        $file = request()->file('file');
        
        // Determine file type
        if(preg_match('(mp4|mov|wmv|flv|avi|ogg|qt)', $file->getClientOriginalName()) === 1) {
            $type = 'video';
        } else {
            $type = 'image';
        }

        Story::create([
            'user_id' => auth()->id(),
            'type' => 'admin',
            'admin_accepted' => 1,
            'file_type' => $type,
            'title' => request('title'),
            'file' => $file,
            'cover' => request()->file('cover'),
            'filter_image' => request()->file('filter_image'),
        ]);

        return redirect()->route('admin.stories.index')->with('success', __('The action ran successfully!'));
    }

    public function destroy($id)
    {
        $this->authorize('delete', Story::class);

        $story = Story::findOrFail($id);

        $story->delete();

        return back()->with('success', __('The action ran successfully!'));
    }

    public function changeStatus($storyId)
    {
        $story=Story::find($storyId);
        $status = request()->status == "true" ? 1 : 0;

        if (request()->status == "true"){
            Notification::notify('admin', $story->user_id, 1, null, __('Myzzone'), __('Story is accepted'),null);
        }

        $story->update([ 'admin_accepted' => $status ]);
    }
}

<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Tool;
use App\Models\ToolKit;
use App\Models\User;
use App\Http\Requests\CreateToolKitRequest;
use App\Http\Requests\UpdateToolKitRequest;
use App\Http\Requests\StoreToolRequest;
use App\Http\Requests\EditToolRequ;

class DashbordController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');
        $user = $request->user();
        
        $tools = Tool::where(function($q) use ($user) {
            $q->where('is_public', true)
              ->orWhere('owner_id', $user->id);
        })
        ->where('name', 'like', '%' . $query . '%')
        ->get();

        return response()->json([
            'success' => true,
            'tools' => $tools
        ]);
    }
    public function storedTool(StoreToolRequest $request)
    {
        $user = $request->user();
        
        // サムネイル画像を保存
        $thumbnailPath = null;
        if ($request->hasFile('thumbnail_path')) {
            $thumbnailPath = $request->file('thumbnail_path')->storePublicly(
                'tools/thumbnail', 'public'
            );
        }

        // ロゴ画像を保存
        $logoPath = null;
        if ($request->hasFile('logo_path')) {
            $logoPath = $request->file('logo_path')->storePublicly(
                'tools/logo', 'public'
            );
        }

        $tool = $user->ownedTools()->create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
            'thumbnail_path' => $thumbnailPath,
            'logo_path' => $logoPath,
            'url' => $request->input('url'),
            'is_public' => false,
        ]);

        return response()->json([
            'success' => true,
            'message' => $tool->name.'を保存しました',
            'tool' => $tool
        ]);
    }

    public function editTool(EditToolRequ $request , $id)
    {
        $user = $request->user();
        $tool = $user->ownedTools()->find($id);
        if (!$tool) {
            return response()->json([
                'success' => false,
                'message' => 'ツールが見つかりません',
            ], 404);
        } else if (!$tool->owner_id == $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'ツールの所有者が一致していません',
            ], 404);
        }
        $tool->name = $request->input('name');
        $tool->description = $request->input('description');
        $tool->thumbnail_path = $request->file('thumbnail_path')->storePublicly('tools/thumbnail', 'public');
        $tool->logo_path = $request->file('logo_path')->storePublicly('tools/logo', 'public');
        $tool->url = $request->input('url');
        $tool->save();
        return response()->json([
            'success' => true,
            'message' => $tool->name.'を更新しました',
            'tool' => $tool
        ]);
    }

    public function deleteTool(Request $request , $id)
    {
        $user = $request->user();
        $tool = $user->ownedTools()->find($id);
        if (!$tool) {
            return response()->json([
                'success' => false,
                'message' => 'ツールが見つかりません',
            ], 404);
        } else if (!$tool->owner_id == $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'ツールの所有者が一致していません',
            ], 404);
        } 
        $tool->delete();
        return response()->json([
            'success' => true,
            'message' => $tool->name.'を削除しました',
        ]);
    }

    public function toolkits(Request $request)
    {
        $user = $request->user();
        $toolkits = $user->toolkits()->with('tools')->get();
        
        $toolkits->each(function ($toolkit) {
            $toolkit->tools->each(function ($tool) {
                unset($tool->pivot);
            });
        });
    
        return response()->json([
            'success' => true,
            'message' => 'ツールキットを取得しました',
            'toolkits' => $toolkits
        ]);
    }

    public function createToolkit(CreateToolKitRequest $request)
    {
        $user = $request->user();
        // dd($user->toolkit);
        $toolkit = $user->toolkits()->create([
            'name' => $request->input('name'),
            'description' => $request->input('description'),
        ]);
        $toolkit->save();
        return response()->json([
            'success' => true,
            'message' => 'ツールキットを保存しました',
            'toolkit' => $toolkit
        ]);
    }
    public function addTool(Request $request , $id)
    {
        $user = $request->user();
        $toolId = $request->input('tool_id');
        $toolkit = $user->toolkits()->find($id);
        if (!$toolkit->tools->contains($toolId)) {
            $toolkit->tools()->attach($toolId);
        } else {
            $toolkit->tools()->detach($toolId);
        }
        $toolkit->load('tools');
        $toolkit->tools->each(function ($tool) {
            unset($tool->pivot);
        });
        return response()->json([
            'success' => true,
            'message' => 'ツールキットを更新しました',
            'toolkit' => $toolkit
        ]);
        
    }

    public function toolkit(Request $request , $id)
    {
        $user = $request->user();
        $toolkit = $user->toolkits()->find($id);
        $toolkit->load('tools');
        $toolkit->tools->each(function ($tool) {
            unset($tool->pivot);
        });
        return response()->json([
            'success' => true,
            'message' => 'ツールキットを取得しました',
            'toolkit' => $toolkit
        ]);
    }
    public function updateToolkit(UpdateToolKitRequest $request , $id)
    {
        $user = $request->user();
        $toolkit = $user->toolkits()->find($id);
        $toolkit->name = $request->input('name');
        $toolkit->description = $request->input('description');
        $toolkit->save();

        $toolkit->load('tools');
        $toolkit->tools->each(function ($tool) {
            unset($tool->pivot);
        });
        return response()->json([
            'success' => true,
            'message' => 'ツールキットを更新しました',
            'toolkit' => $toolkit
        ]);
    }
    public function deleteToolkit(Request $request , $id)
    {
        $user = $request->user();
        $toolkit = $user->toolkits()->find($id);
        $toolkit->load('tools');
        $toolkit->tools->each(function ($tool) {
            $tool->pivot->delete();
        });
        $toolkit->delete();
        return response()->json([
            'success' => true,
            'message' => $toolkit->name.'を削除しました',
        ]);
    }
}

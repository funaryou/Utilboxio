<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Tool;
use App\Models\ToolKit;
use App\Models\User;
use App\Http\Requests\CreateToolKitRequest;
use App\Http\Requests\UpdateToolKitRequest;
class DashbordController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');
        $tools = Tool::where('name', 'like', '%' . $query . '%')->get();
        return response()->json([
            'success' => true,
            'tools' => $tools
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

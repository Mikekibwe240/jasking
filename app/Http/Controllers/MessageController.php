<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Message;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {
            $user = Auth::user();
            
            if (!$user) {
                return redirect()->route('login');
            }
            
            // Paramètres de recherche / filtre
            $q = $request->query('q');
            $unread = $request->query('unread'); // '1' pour filtrer non lus

            // Récupérer les messages reçus (pagination séparée via 'received_page')
            $receivedMessagesQuery = Message::where('receiver_id', $user->id)
                ->with(['sender'])
                ->orderBy('created_at', 'desc');

            if (!empty($q)) {
                $receivedMessagesQuery->where(function ($query) use ($q) {
                    $query->where('subject', 'like', "%{$q}%")
                          ->orWhere('content', 'like', "%{$q}%")
                          ->orWhereHas('sender', function ($q2) use ($q) {
                              $q2->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
                          });
                });
            }

            if ($unread === '1') {
                $receivedMessagesQuery->where('is_read', false);
            }

            $receivedMessages = $receivedMessagesQuery->paginate(8, ['*'], 'received_page');
                
            // Récupérer les messages envoyés (pagination séparée via 'sent_page')
            $sentMessagesQuery = Message::where('sender_id', $user->id)
                ->with(['receiver'])
                ->orderBy('created_at', 'desc');

            if (!empty($q)) {
                $sentMessagesQuery->where(function ($query) use ($q) {
                    $query->where('subject', 'like', "%{$q}%")
                          ->orWhere('content', 'like', "%{$q}%")
                          ->orWhereHas('receiver', function ($q2) use ($q) {
                              $q2->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%");
                          });
                });
            }

            $sentMessages = $sentMessagesQuery->paginate(8, ['*'], 'sent_page');
            
            return view('messages.index', compact('receivedMessages', 'sentMessages'));
        } catch (\Exception $e) {
            Log::error('Erreur MessageController@index: ' . $e->getMessage());
            return back()->with('error', 'Erreur lors du chargement des messages: ' . $e->getMessage());
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Récupérer tous les utilisateurs sauf l'utilisateur connecté
        $users = User::where('id', '!=', Auth::id())->get();
        
        return view('messages.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => 'required|exists:users,id|different:' . Auth::id(),
            'subject' => 'required|string|max:100',
            'content' => 'required|string|max:1000',
            'attachment' => 'nullable|file|mimes:jpeg,png,jpg,pdf,doc,docx|max:5120', // 5MB max
        ]);

        $data = [
            'sender_id' => Auth::id(),
            'receiver_id' => $validated['receiver_id'],
            'subject' => $validated['subject'],
            'content' => $validated['content'],
        ];

        // Gérer la pièce jointe si présente
        if ($request->hasFile('attachment')) {
            $data['attachment'] = $request->file('attachment')->store('messages', 'public');
        }

        Message::create($data);

        return redirect()->route('messages.index')
            ->with('success', 'Message envoyé avec succès !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // TODO: Implémenter l'affichage d'un message
        return redirect()->route('messages.index');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Les messages ne sont généralement pas éditables
        return redirect()->route('messages.index');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Les messages ne sont généralement pas éditables
        return redirect()->route('messages.index');
    }

    /**
     * Show the form for replying to a message.
     */
    public function reply(string $id)
    {
        $message = Message::findOrFail($id);
        
        // Vérifier que l'utilisateur connecté est le destinataire du message
        if ($message->receiver_id !== Auth::id()) {
            return redirect()->route('messages.index')
                ->with('error', 'Vous ne pouvez répondre qu\'aux messages qui vous sont adressés.');
        }
        
        // Récupérer tous les utilisateurs sauf l'utilisateur connecté
        $users = User::where('id', '!=', Auth::id())->get();
        
        // Préparer les données pour la réponse
        $replyData = [
            'recipient_id' => $message->sender_id,
            'subject' => 'Re: ' . $message->subject,
            'original_message' => $message
        ];
        
        return view('messages.create', compact('users', 'replyData'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // TODO: Implémenter la suppression d'un message
        return redirect()->route('messages.index');
    }
}

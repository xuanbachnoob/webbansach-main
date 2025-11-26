<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\Book;
use App\Models\Category;

class ChatController extends Controller
{
    public function send(Request $request)
    {
        try {
            $request->validate([
                'message' => 'required|string|max:500'
            ]);

            $message = $request->message;
            
            // Kiểm tra xem có phải câu hỏi về sách không
            $bookInfo = $this->detectBookQuery($message);
            
            if ($bookInfo) {
                return response()->json([
                    'success' => true,
                    'message' => $bookInfo
                ]);
            }

            // Nếu không phải câu hỏi về sách, dùng Gemini AI
            return $this->getGeminiResponse($message);

        } catch (\Exception $e) {
            Log::error('Chat Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Xin lỗi, có lỗi xảy ra. Vui lòng thử lại sau.'
            ], 500);
        }
    }

    /**
     * Phát hiện và xử lý câu hỏi về sách
     */
    private function detectBookQuery($message)
    {
        $message = strtolower($message);
        
        // 1. Tìm kiếm sách theo tên
        if (preg_match('/(giá|bao nhiêu|giá sách|giá bán).*?([\w\s]+)/i', $message, $matches)) {
            $bookName = trim($matches[2] ?? '');
            
            if ($bookName) {
                $book = Book::where('title', 'LIKE', "%{$bookName}%")
                           ->first();
                
                if ($book) {
                    $price = $book->sale_price ?? $book->price;
                    return "Sách '{$book->title}' có giá: " . number_format($price) . "đ\n" .
                           "Tác giả: {$book->author}\n" .
                           "Tình trạng: " . ($book->stock > 0 ? "Còn hàng ({$book->stock} cuốn)" : "Hết hàng");
                }
                
                // Tìm kiếm gần đúng
                $similarBooks = Book::where('title', 'LIKE', "%{$bookName}%")
                                   ->limit(3)
                                   ->get();
                
                if ($similarBooks->isNotEmpty()) {
                    $result = "Tôi tìm thấy một số sách tương tự:\n\n";
                    foreach ($similarBooks as $book) {
                        $price = $book->sale_price ?? $book->price;
                        $result .= "{$book->title}\n";
                        $result .= "Giá: " . number_format($price) . "đ\n";
                        $result .= "Kho: {$book->stock} cuốn\n\n";
                    }
                    return $result;
                }
                
                return "Xin lỗi, tôi không tìm thấy sách '{$bookName}'. Bạn có thể kiểm tra lại tên sách không?";
            }
        }
        
        // 2. Danh sách sách mới nhất
        if (preg_match('/(sách mới|sách mới nhất|sách vừa ra)/i', $message)) {
            $newBooks = Book::orderBy('created_at', 'desc')
                          ->limit(5)
                          ->get();
            
            if ($newBooks->isNotEmpty()) {
                $result = "📚 Danh sách sách mới nhất:\n\n";
                foreach ($newBooks as $book) {
                    $price = $book->sale_price ?? $book->price;
                    $result .= "• {$book->title}\n";
                    $result .= "  Giá: " . number_format($price) . "đ\n\n";
                }
                return $result;
            }
        }
        
        // 3. Sách bán chạy
        if (preg_match('/(bán chạy|phổ biến|nổi bật)/i', $message)) {
            $popularBooks = Book::where('stock', '>', 0)
                              ->orderBy('created_at', 'desc')
                              ->limit(5)
                              ->get();
            
            if ($popularBooks->isNotEmpty()) {
                $result = "Sách bán chạy:\n\n";
                foreach ($popularBooks as $book) {
                    $price = $book->sale_price ?? $book->price;
                    $result .= "• {$book->title}\n";
                    $result .= "  Giá: " . number_format($price) . "đ\n\n";
                }
                return $result;
            }
        }
        
        // 4. Tìm theo thể loại
        if (preg_match('/(thể loại|danh mục|loại sách)\s+([\w\s]+)/i', $message, $matches)) {
            $categoryName = trim($matches[2] ?? '');
            
            $category = Category::where('name', 'LIKE', "%{$categoryName}%")->first();
            
            if ($category) {
                $books = Book::where('category_id', $category->id)
                           ->limit(5)
                           ->get();
                
                if ($books->isNotEmpty()) {
                    $result = "Sách thuộc thể loại '{$category->name}':\n\n";
                    foreach ($books as $book) {
                        $price = $book->sale_price ?? $book->price;
                        $result .= "• {$book->title}\n";
                        $result .= "  Giá: " . number_format($price) . "đ\n\n";
                    }
                    return $result;
                }
            }
        }
        
        // 5. Tìm kiếm chung
        if (preg_match('/(tìm|tìm kiếm|có sách|có không)\s+([\w\s]+)/i', $message, $matches)) {
            $keyword = trim($matches[2] ?? '');
            
            $books = Book::where('title', 'LIKE', "%{$keyword}%")
                       ->orWhere('author', 'LIKE', "%{$keyword}%")
                       ->limit(5)
                       ->get();
            
            if ($books->isNotEmpty()) {
                $result = "🔍 Kết quả tìm kiếm cho '{$keyword}':\n\n";
                foreach ($books as $book) {
                    $price = $book->sale_price ?? $book->price;
                    $result .= "• {$book->title}\n";
                    $result .= "  Tác giả: {$book->author}\n";
                    $result .= "  Giá: " . number_format($price) . "đ\n\n";
                }
                return $result;
            }
            
            return "Xin lỗi, tôi không tìm thấy sách nào phù hợp với '{$keyword}'.";
        }
        
        return null; // Không phải câu hỏi về sách
    }

    /**
     * Gọi Gemini AI cho các câu hỏi chung
     */
    private function getGeminiResponse($message)
    {
        $apiKey = env('GEMINI_API_KEY');
        
        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'API key chưa được cấu hình.'
            ], 500);
        }

        // Lấy thông tin ngữ cảnh từ database
        $totalBooks = Book::count();
        $categories = Category::pluck('name')->toArray();
        $categoriesText = implode(', ', $categories);

        $systemContext = "Bạn là trợ lý ảo của cửa hàng sách online.
Thông tin cửa hàng:
- Tổng số sách: {$totalBooks} đầu sách
- Các thể loại: {$categoriesText}

Nhiệm vụ của bạn:
- Tư vấn sách cho khách hàng
- Trả lời câu hỏi về đơn hàng, giao hàng, thanh toán
- Hỗ trợ khách hàng thân thiện và chuyên nghiệp
- Trả lời ngắn gọn (tối đa 3 câu)
- Sử dụng tiếng Việt

Lưu ý: Nếu khách hỏi về giá sách cụ thể, hãy bảo họ cung cấp tên sách để tra cứu chính xác.

Câu hỏi: {$message}";

        try {
            $response = Http::timeout(30)
                ->withHeaders(['Content-Type' => 'application/json'])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/gemini-2.5-flash:generateContent?key={$apiKey}", [
                    'contents' => [
                        ['parts' => [['text' => $systemContext]]]
                    ],
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 300,
                        'topP' => 0.8,
                        'topK' => 10
                    ]
                ]);

            if ($response->successful()) {
                $data = $response->json();
                
                if (isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                    return response()->json([
                        'success' => true,
                        'message' => trim($data['candidates'][0]['content']['parts'][0]['text'])
                    ]);
                }
            }

            Log::error('Gemini API Error', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Xin lỗi, tôi không thể trả lời lúc này.'
            ], 500);

        } catch (\Exception $e) {
            Log::error('Gemini Error: ' . $e->getMessage());
            
            return response()->json([
                'success' => false,
                'message' => 'Xin lỗi, có lỗi xảy ra.'
            ], 500);
        }
    }
}
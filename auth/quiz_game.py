import random # सवालों को शफल (shuffle) करने के लिए
import os     # स्क्रीन क्लियर करने के लिए (Terminal को साफ रखने के लिए)

# ===============================================
# 1. डेटा स्ट्रक्चर (Questions Data)
# ===============================================

questions = [
    {
        "question": "Python में कमेंट के लिए किस सिंबल का उपयोग किया जाता है?",
        "options": ["A. //", "B. /* */", "C. #", "D. --"],
        "answer": "C"
    },
    {
        "question": "किस डेटा टाइप को Python में अपरिवर्तनीय (Immutable) माना जाता है?",
        "options": ["A. List", "B. Dictionary", "C. Tuple", "D. Set"],
        "answer": "C"
    },
    {
        "question": "Python में 'for' लूप का मुख्य उद्देश्य क्या है?",
        "options": ["A. Conditional execution", "B. Iteration over a sequence", "C. Defining functions", "D. Creating classes"],
        "answer": "B"
    },
    {
        "question": "Python में किस कीवर्ड का उपयोग फंक्शन को डिफाइन करने के लिए किया जाता है?",
        "options": ["A. func", "B. define", "C. def", "D. function"],
        "answer": "C"
    },
    {
        "question": "Python में लिस्ट (List) को क्रिएट करने के लिए किस ब्रैकेट का उपयोग किया जाता है?",
        "options": ["A. Curley Braces {}", "B. Square Brackets []", "C. Parentheses ()", "D. Angle Brackets <>"],
        "answer": "B"
    },
    {
        "question": "Python में किसी वेरिएबल के डेटाटाइप को जानने के लिए किस फंक्शन का उपयोग किया जाता है?",
        "options": ["A. sizeof()", "B. type()", "C. typeof()", "D. get_type()"],
        "answer": "B"
    },
]

# ===============================================
# 2. सहायक फ़ंक्शन (Helper Functions)
# ===============================================

def clear_screen():
    """Terminal/Console स्क्रीन को साफ़ करता है।"""
    # 'nt' (Windows) के लिए 'cls' और बाकी OS (Linux/Mac) के लिए 'clear' का उपयोग करता है
    os.system('cls' if os.name == 'nt' else 'clear')

def check_answer(user_input, correct_answer):
    """उपयोगकर्ता के इनपुट की जाँच करता है।"""
    return user_input.strip().upper() == correct_answer.strip().upper()

# ===============================================
# 3. वेलकम और क्विज़ फ़ंक्शन (Main Logic)
# ===============================================

def display_welcome():
    """शुरुआती मैसेज और खिलाड़ी का नाम दिखाता/पूछता है।"""
    clear_screen()
    print("="*40)
    print("        🌟 Python Quiz Challenge 🌟")
    print("="*40)
    name = input("➡️  कृपया अपना नाम दर्ज करें: ")
    print(f"\nनमस्ते, {name}! क्विज़ शुरू करने के लिए तैयार हो जाइए।")
    input("\nजारी रखने के लिए Enter दबाएं...")

def display_results(score, total_q):
    """क्विज़ खत्म होने पर फाइनल स्कोर दिखाता है।"""
    percentage = (score / total_q) * 100
    print("\n" + "="*40)
    print("🏆 क्विज़ परिणाम (Quiz Results) 🏆")
    print("="*40)
    print(f"✅ सही उत्तरों की संख्या: {score}")
    print(f"❓ कुल सवाल: {total_q}")
    print(f"📊 प्रदर्शन प्रतिशत (Performance %): **{percentage:.2f}%**")
    print("="*40)

    if percentage >= 80:
        print("🎉 शानदार! आप Python के गुरु हैं।")
    elif percentage >= 50:
        print("👍 अच्छा प्रयास! आपको बुनियादी बातों की अच्छी समझ है।")
    else:
        print("✍️  अगली बार बेहतर करें! अभ्यास जारी रखें।")

def run_quiz(questions):
    """मुख्य क्विज़ लॉजिक चलाता है।"""
    score = 0
    total_q = len(questions)
    
    # सवालों को रैंडमली शफल करें
    random.shuffle(questions) 

    for i, q_data in enumerate(questions):
        clear_screen()
        print(f"--- सवाल {i + 1} of {total_q} | स्कोर: {score} ---")
        print("\n❓ " + q_data['question'])
        
        # विकल्प दिखाना
        for option in q_data['options']:
            print(f"   {option}")

        # वैलिड इनपुट लेने के लिए लूप
        valid_input = False
        while not valid_input:
            user_answer = input("\nअपना विकल्प चुनें (A, B, C, D): ").strip().upper()
            if user_answer in ['A', 'B', 'C', 'D']:
                valid_input = True
            else:
                print("⚠️  अमान्य इनपुट। कृपया केवल A, B, C, या D टाइप करें।")

        # जवाब चेक करना और स्कोर अपडेट करना
        if check_answer(user_answer, q_data['answer']):
            print("\n✅ **सही जवाब!**")
            score += 1
        else:
            print(f"\n❌ **गलत जवाब।** सही उत्तर है: **{q_data['answer']}**")
        
        input("\nअगले सवाल के लिए Enter दबाएं...")

    # क्विज़ खत्म होने पर रिजल्ट दिखाना
    display_results(score, total_q)
    return score

# ===============================================
# 4. प्रोग्राम का मुख्य प्रवेश बिंदु (Main Execution)
# ===============================================

if __name__ == "__main__":
    display_welcome()
    run_quiz(questions)
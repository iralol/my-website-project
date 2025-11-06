<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class VocaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('vocabularies')->insert([
        ['chinese_word' => '爱', 'pinyin' => 'ài', 'english_meaning' => 'love', 'level' => 'HSK1', 'audio_url' => '/audio/ai4.mp3'],
        ['chinese_word' => '八', 'pinyin' => 'bā', 'english_meaning' => 'eight', 'level' => 'HSK1', 'audio_url' => '/audio/ba1.mp3'],
        ['chinese_word' => '爸爸', 'pinyin' => 'bàba', 'english_meaning' => 'father', 'level' => 'HSK1', 'audio_url' => '/audio/ba4ba.mp3'], 
        ['chinese_word' => '不客气', 'pinyin' => 'bú kèqi', 'english_meaning' => 'you are welcome', 'level' => 'HSK1','audio_url' => '/audio/bu2ke4qi.mp3'],
        ['chinese_word' => '不', 'pinyin' => 'bù', 'english_meaning' => 'not/no', 'level' => 'HSK1', 'audio_url' => '/audio/bu4.mp3'],
        ['chinese_word' => '吃', 'pinyin' => 'chī', 'english_meaning' => 'to eat', 'level' => 'HSK1', 'audio_url' => '/audio/chi1.mp3'],
        ['chinese_word' => '出租车', 'pinyin' => 'chūzūchē', 'english_meaning' => 'taxi', 'level' => 'HSK1','audio_url' => '/audio/chu1zu1che1.mp3'],
        ['chinese_word' => '打电话', 'pinyin' => 'dǎ diànhuà', 'english_meaning' => 'make a phone call', 'level' => 'HSK1','audio_url' => '/audio/da3dian4hua4.mp3'],
        ['chinese_word' => '大', 'pinyin' => 'dà', 'english_meaning' => 'big', 'level' => 'HSK1','audio_url' => '/audio/da4.mp3'],
        ['chinese_word' => '飞机', 'pinyin' => 'fēijī', 'english_meaning' => 'airplane', 'level' => 'HSK1','audio_url' => '/audio/fei1ji.mp3'],
        ['chinese_word' => '高兴', 'pinyin' => 'gāoxìng', 'english_meaning' => 'happy', 'level' => 'HSK1','audio_url' => '/audio/gao1xing.mp3'],
        ['chinese_word' => '工作', 'pinyin' => 'gōngzuò', 'english_meaning' => 'jobs', 'level' => 'HSK1','audio_url' => '/audio/gong1zuo4.mp3'],
        ['chinese_word' => '狗', 'pinyin' => 'gǒu', 'english_meaning' => 'dog', 'level' => 'HSK1','audio_url' => '/audio/gou3.mp3'],
        ['chinese_word' => '汉语', 'pinyin' => 'Hànyǔ', 'english_meaning' => 'Chinese language', 'level' => 'HSK1','audio_url' => '/audio/Han4yu.mp3'],
        ['chinese_word' => '好', 'pinyin' => 'hǎo', 'english_meaning' => 'good', 'level' => 'HSK1','audio_url' => '/audio/hao3.mp3'],
        ['chinese_word' => '会', 'pinyin' => 'huì', 'english_meaning' => 'meeting', 'level' => 'HSK1','audio_url' => '/audio/hui4.mp3'],
        ['chinese_word' => '家', 'pinyin' => 'jiā', 'english_meaning' => 'family/home', 'level' => 'HSK1','audio_url' => '/audio/jia1.mp3'],
        ['chinese_word' => '谢谢', 'pinyin' => 'xièxie', 'english_meaning' => 'thank you', 'level' => 'HSK1','audio_url' => '/audio/xie4xie.mp3'],
        ['chinese_word' => '再见', 'pinyin' => 'zàijiàn', 'english_meaning' => 'goodbye', 'level' => 'HSK1','audio_url' => '/audio/zai4jian4.mp3'],
        ['chinese_word' => '请', 'pinyin' => 'qǐng', 'english_meaning' => 'please', 'level' => 'HSK1','audio_url' => '/audio/qing3.mp3'],
    ]);
    }
}

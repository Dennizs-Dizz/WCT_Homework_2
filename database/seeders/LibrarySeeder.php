<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Category;
use App\Models\Member;
use Illuminate\Database\Seeder;

class LibrarySeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect([
            'Computer Science', 'Engineering', 'Mathematics',
            'Khmer Literature', 'English', 'Science',
        ])->mapWithKeys(fn ($name) => [$name => Category::create(['name' => $name])]);

        // [isbn, title, author, category, year, copies, shelf]
        $books = [
            ['978-0-13-468599-1', 'Clean Code', 'Robert C. Martin', 'Computer Science', 2008, 3, 'A-01'],
            ['978-1-4919-1889-0', 'Learning PHP, MySQL & JavaScript', 'Robin Nixon', 'Computer Science', 2021, 2, 'A-02'],
            ['978-0-262-03384-8', 'Introduction to Algorithms', 'Thomas H. Cormen', 'Computer Science', 2009, 0, 'A-03'],
            ['978-0-13-235088-4', 'The Pragmatic Programmer', 'Andrew Hunt', 'Computer Science', 2019, 4, 'A-04'],
            ['978-0-596-51774-8', 'JavaScript: The Good Parts', 'Douglas Crockford', 'Computer Science', 2008, 1, 'A-05'],
            ['978-0-13-110362-7', 'The C Programming Language', 'Brian W. Kernighan', 'Computer Science', 1988, 2, 'A-06'],
            ['978-1-4493-7360-6', 'Designing Data-Intensive Applications', 'Martin Kleppmann', 'Computer Science', 2017, 3, 'A-07'],
            ['978-0-07-338309-4', 'Engineering Mechanics', 'Russell C. Hibbeler', 'Engineering', 2016, 4, 'B-01'],
            ['978-0-13-444189-5', 'Fundamentals of Electric Circuits', 'Charles Alexander', 'Engineering', 2016, 2, 'B-02'],
            ['978-0-07-339817-3', 'Thermodynamics: An Engineering Approach', 'Yunus Cengel', 'Engineering', 2014, 0, 'B-03'],
            ['978-0-13-396980-8', 'Mechanics of Materials', 'Russell C. Hibbeler', 'Engineering', 2017, 5, 'B-04'],
            ['978-1-119-49584-0', 'Engineering Economy', 'William Sullivan', 'Engineering', 2018, 1, 'B-05'],
            ['978-1-118-96059-2', 'Calculus: Early Transcendentals', 'James Stewart', 'Mathematics', 2015, 5, 'C-01'],
            ['978-0-13-418566-9', 'Linear Algebra and Its Applications', 'David C. Lay', 'Mathematics', 2015, 3, 'C-02'],
            ['978-0-471-72864-2', 'Advanced Engineering Mathematics', 'Erwin Kreyszig', 'Mathematics', 2011, 2, 'C-03'],
            ['978-0-321-94727-1', 'Discrete Mathematics', 'Richard Johnsonbaugh', 'Mathematics', 2017, 0, 'C-04'],
            ['978-0-13-474965-3', 'Probability and Statistics', 'Morris DeGroot', 'Mathematics', 2012, 4, 'C-05'],
            ['978-9-99-635712-4', 'Tum Teav', 'Preap Botumthera Som', 'Khmer Literature', 2005, 6, 'D-01'],
            ['978-9-99-635713-1', 'Reamker', 'Anonymous', 'Khmer Literature', 1999, 3, 'D-02'],
            ['978-9-99-635714-8', 'Neang Kakey', 'Anonymous', 'Khmer Literature', 2003, 2, 'D-03'],
            ['978-9-99-635715-5', 'Cambodian Folk Tales', 'Various authors', 'Khmer Literature', 2011, 5, 'D-04'],
            ['978-9-99-635716-2', 'Khmer Proverbs', 'Various authors', 'Khmer Literature', 2008, 1, 'D-05'],
            ['978-0-19-431251-3', 'Oxford Practice Grammar', 'John Eastwood', 'English', 2019, 0, 'E-01'],
            ['978-1-10-761640-3', 'English Grammar in Use', 'Raymond Murphy', 'English', 2019, 6, 'E-02'],
            ['978-0-19-402508-7', 'Oxford Advanced Learner\'s Dictionary', 'Sally Wehmeier', 'English', 2015, 3, 'E-03'],
            ['978-0-14-143951-8', 'Pride and Prejudice', 'Jane Austen', 'English', 2003, 2, 'E-04'],
            ['978-0-553-38016-3', 'A Brief History of Time', 'Stephen Hawking', 'Science', 1998, 4, 'F-01'],
            ['978-0-393-35564-2', 'Cosmos', 'Carl Sagan', 'Science', 2013, 2, 'F-02'],
            ['978-0-19-929115-1', 'The Selfish Gene', 'Richard Dawkins', 'Science', 2016, 1, 'F-03'],
            ['978-0-393-06137-3', 'Astrophysics for People in a Hurry', 'Neil deGrasse Tyson', 'Science', 2017, 3, 'F-04'],
        ];

        foreach ($books as [$isbn, $title, $author, $cat, $year, $copies, $shelf]) {
            Book::create([
                'isbn' => $isbn, 'title' => $title, 'author' => $author,
                'category_id' => $categories[$cat]->id,
                'year' => $year, 'copies' => $copies, 'shelf' => $shelf,
            ]);
        }

        $people = [
            ['Sok Dara', 'dara.sok@student.rupp.edu.kh', '012 345 678'],
            ['Chan Sophea', 'sophea.chan@student.rupp.edu.kh', '097 221 908'],
            ['Kim Lida', null, '088 765 432'],
            ['Heng Rithy', 'rithy.heng@student.rupp.edu.kh', null],
            ['Ly Bopha', 'bopha.ly@student.rupp.edu.kh', '016 554 320'],
            ['Vann Sreyneang', 'sreyneang.vann@student.rupp.edu.kh', '010 667 112'],
            ['Pich Vanna', 'vanna.pich@student.rupp.edu.kh', '011 908 345'],
            ['Meas Sokha', 'sokha.meas@student.rupp.edu.kh', '092 118 764'],
            ['Chea Rotha', 'rotha.chea@student.rupp.edu.kh', '015 332 890'],
            ['Nhem Srey Pov', 'sreypov.nhem@student.rupp.edu.kh', '069 774 521'],
            ['Tep Visal', 'visal.tep@student.rupp.edu.kh', '078 220 443'],
            ['Ouk Chantha', null, '096 551 876'],
            ['Seng Piseth', 'piseth.seng@student.rupp.edu.kh', '087 913 220'],
            ['Roeun Kalyan', 'kalyan.roeun@student.rupp.edu.kh', '017 445 009'],
            ['Yim Sreymom', 'sreymom.yim@student.rupp.edu.kh', '093 866 117'],
            ['Khun Makara', 'makara.khun@student.rupp.edu.kh', '012 700 381'],
            ['Dy Samnang', 'samnang.dy@student.rupp.edu.kh', null],
            ['Prak Chenda', 'chenda.prak@student.rupp.edu.kh', '098 330 254'],
            ['Sao Vireak', 'vireak.sao@student.rupp.edu.kh', '081 692 748'],
            ['Em Socheata', 'socheata.em@student.rupp.edu.kh', '070 118 905'],
        ];

        $members = collect($people)->map(fn ($p, $i) => Member::create([
            'code' => sprintf('MEM-%04d', $i + 1),
            'name' => $p[0], 'email' => $p[1], 'phone' => $p[2],
            'joined_at' => now()->subDays(rand(10, 120)),
        ]));

        $bookIds = Book::pluck('id');
        foreach ($members->take(12) as $member) {
            $borrowed = now()->subDays(rand(1, 20));
            Borrowing::create([
                'member_id'   => $member->id,
                'book_id'     => $bookIds->random(),
                'borrowed_at' => $borrowed,
                'due_date'    => $borrowed->copy()->addDays(14),
                'returned_at' => rand(0, 1) ? $borrowed->copy()->addDays(rand(3, 12)) : null,
            ]);
        }
    }
}

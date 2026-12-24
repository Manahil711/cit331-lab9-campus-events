# Lab 9 notes

## Task 1: arrays
1. What does unset() leave behind in the keys of an indexed array?
   It leaves a gap in the keys (it does not renumber them). For example, removing key 1 leaves keys 0 and 2.
2. Why did array_filter print keys 2, 3, 4? How do I get a fresh list?
   Because array_filter preserves the original keys of the matching elements. Wrap the result in array_values() to get a fresh list indexed from 0.
3. What is the PHP equivalent of JavaScript's map, filter and reduce?
   array_map(), array_filter(), and array_reduce().
4. What does usort need as its second argument, and what does <=> return?
   It needs a comparison callback function. The spaceship operator (<=>) returns -1 if the left value is less, 0 if equal, and 1 if greater.
5. Why is an array of records the same shape as JSON?
   Because JSON is a list of objects (key-value pairs), which maps directly to an indexed array of associative arrays in PHP (json_decode with true).
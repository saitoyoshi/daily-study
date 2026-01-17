#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  char s[109];
  scanf("%s", s);
  int len = strlen(s);
  int end = len - 1;
  int start = 0;
  for (int i = end; i >= 0; i--) {
	if (s[i] == '.') {
		start = i + 1;
		break;
	}
  }
  while (start <= end) {
	putchar(s[start]);
	start++;
  }
  puts("");
  return 0;
}

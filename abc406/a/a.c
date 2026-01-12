#include <stdio.h>
#include <stdlib.h>
#include <string.h>

int main(void)
{
  int a,b,c,d;
  scanf("%d %d %d %d",&a,&b,&c,&d);
  if (c < a) {
	puts("Yes");
  } else if (c == a && d < b) {
	puts("Yes");
  } else {
	puts("No");
  }
  return 0;
}
